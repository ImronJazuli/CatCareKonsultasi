<?php

namespace App\Services;

use App\Models\ChatMessage;
use App\Models\ConsultationMessage;
use App\Models\DoctorConsultation;
use App\Models\DoctorProfile;
use App\Models\MedicalRecord;
use App\Models\Pet;
use App\Models\PracticeSchedule;
use App\Models\Product;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DoctorWorkspaceService
{
    private const HUES = [252, 275, 206, 162, 181, 35, 25, 195, 330, 145];

    /**
     * Build the full state payload for the Doctor React workspace (/dokter).
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    public function buildPayload(User $user, array $overrides = []): array
    {
        $now = now();
        $currentYear = $now->year;
        $todayStart = $now->copy()->startOfDay();
        $yesterdayStart = $now->copy()->subDay()->startOfDay();
        $thisMonthStart = $now->copy()->startOfMonth();
        $prevMonthStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $prevMonthEnd = $now->copy()->subMonthNoOverflow()->endOfMonth();
        $fourWeeksAgo = $now->copy()->subDays(28)->startOfDay();

        $hasProfilesTable = Schema::hasTable('doctor_profiles');
        $hasConsultationsTable = Schema::hasTable('doctor_consultations');
        $hasSchedulesTable = Schema::hasTable('practice_schedules');
        $migrationReady = $hasProfilesTable && $hasConsultationsTable;

        $products = Schema::hasTable('products')
            ? Product::query()->orderByDesc('stock')->orderBy('name')->get()
            : collect();

        $doctors = $this->loadDoctors($user, $hasProfilesTable);

        $practiceSchedules = $hasSchedulesTable
            ? PracticeSchedule::query()
                ->with('doctor')
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get()
            : collect();

        $pets = Schema::hasTable('pets')
            ? Pet::query()->with('owner:id,name')->latest('id')->take(120)->get()
            : collect();

        $reservations = Schema::hasTable('reservations')
            ? Reservation::query()
                ->with(['customer:id,name,email', 'pet:id,name,species,breed,color_markings,photo_path', 'doctor:id,name', 'payments'])
                ->whereIn('status', [
                    Reservation::STATUS_CONFIRMED,
                    Reservation::STATUS_CHECKED_IN,
                    Reservation::STATUS_IN_PROGRESS,
                    Reservation::STATUS_COMPLETED,
                ])
                ->latest('id')
                ->take(60)
                ->get()
            : collect();

        $medicalRecords = Schema::hasTable('medical_records')
            ? MedicalRecord::query()
                ->with(['pet.owner:id,name', 'doctor:id,name', 'reservation:id,reservation_code', 'prescriptions'])
                ->latest('id')
                ->take(60)
                ->get()
            : collect();

        $consultations = $hasConsultationsTable
            ? DoctorConsultation::query()
                ->with(array_filter([
                    'customer',
                    'doctor',
                    'recommendedProduct',
                    Schema::hasTable('pets') ? 'pet' : null,
                    Schema::hasTable('consultation_messages') ? 'messages.sender' : null,
                ]))
                ->latest()
                ->take(80)
                ->get()
            : collect();

        $screenings = $this->loadAiScreenings($now);

        $monthlyCur = array_fill(0, 12, 0);
        $monthlyPrev = array_fill(0, 12, 0);
        $heatmap = array_fill(0, 4, array_fill(0, 7, 0));
        $urgencyCounts = array_fill_keys(DoctorConsultation::URGENCIES, 0);
        $dailyTrend = array_fill(0, 8, 0);

        $waitingCount = 0;
        $handlingCount = 0;
        $scheduledCount = 0;
        $completedCount = 0;
        $todayConsultationsCount = 0;
        $yesterdayConsultationsCount = 0;
        $monthConsultationsCount = 0;
        $prevMonthConsultationsCount = 0;

        foreach ($consultations as $item) {
            match ($item->status) {
                DoctorConsultation::STATUS_MENUNGGU => $waitingCount++,
                DoctorConsultation::STATUS_DITANGANI => $handlingCount++,
                DoctorConsultation::STATUS_DIJADWALKAN => $scheduledCount++,
                DoctorConsultation::STATUS_SELESAI => $completedCount++,
                default => null,
            };

            if (array_key_exists($item->urgency, $urgencyCounts)) {
                $urgencyCounts[$item->urgency]++;
            }

            $created = $item->created_at;
            if (! $created) {
                continue;
            }

            if ($created->year === $currentYear) {
                $monthlyCur[$created->month - 1]++;
            } elseif ($created->year === $currentYear - 1) {
                $monthlyPrev[$created->month - 1]++;
            }

            if ($created->gte($todayStart)) {
                $todayConsultationsCount++;
            } elseif ($created->gte($yesterdayStart) && $created->lt($todayStart)) {
                $yesterdayConsultationsCount++;
            }

            if ($created->gte($thisMonthStart)) {
                $monthConsultationsCount++;
            } elseif ($created->gte($prevMonthStart) && $created->lte($prevMonthEnd)) {
                $prevMonthConsultationsCount++;
            }

            if ($created->gte($fourWeeksAgo)) {
                $col = $created->dayOfWeekIso - 1;
                $hour = $created->hour;
                $row = $hour < 8 ? 0 : ($hour < 12 ? 1 : ($hour < 16 ? 2 : 3));
                $heatmap[$row][$col]++;
            }

            $daysAgo = (int) $created->copy()->startOfDay()->diffInDays($todayStart, false);
            if ($daysAgo >= 0 && $daysAgo < 8) {
                $dailyTrend[7 - $daysAgo]++;
            }
        }

        // If migrations are not yet applied on local MySQL, surface AI screening activity metrics safely
        if (! $hasConsultationsTable) {
            foreach ($screenings as $scr) {
                $u = $scr['latestUrgency'];
                if (array_key_exists($u, $urgencyCounts)) {
                    $urgencyCounts[$u]++;
                }
            }
        }

        $totalConsultationsCount = $consultations->count();
        $handledTotal = $handlingCount + $scheduledCount + $completedCount;
        $triageScore = $totalConsultationsCount > 0
            ? (int) round(($handledTotal / $totalConsultationsCount) * 100)
            : 100;

        $urgencyBreakdown = collect(DoctorConsultation::URGENCIES)
            ->map(fn (string $level) => [
                'label' => $level,
                'value' => $urgencyCounts[$level] ?? 0,
            ])
            ->values()
            ->all();

        $emergencyWaitingNotices = $consultations
            ->where('status', DoctorConsultation::STATUS_MENUNGGU)
            ->take(3)
            ->map(fn (DoctorConsultation $c) => [
                'id' => 'cons-'.$c->id,
                'kind' => $c->urgency === DoctorConsultation::URGENCY_DARURAT ? 'urgent' : 'queue',
                'text' => "[{$c->urgency}] {$c->pet_name} ({$c->pet_type}) — {$c->customer_name}",
                'ago' => (int) max(0, ($c->created_at ?? $now)->diffInMinutes($now)),
            ]);

        $highScreenings = $screenings->filter(fn (array $s) => in_array($s['latestUrgency'], ['DARURAT', 'SEGERA'], true));
        $screeningNotices = $highScreenings->take(3)->map(fn (array $s) => [
            'id' => 'scr-'.$s['customerId'],
            'kind' => 'screening',
            'text' => "Skrining AI {$s['latestUrgency']}: {$s['customerName']}",
            'ago' => (int) $s['updatedMinutes'],
        ]);

        return [
            'storeName' => config('app.name', 'BCR Petcare'),
            'migrationReady' => $migrationReady,
            'initialTab' => $overrides['initialTab'] ?? 'dashboard',
            'user' => $this->formatUser($user, $hasProfilesTable),
            'urls' => [
                'data' => route('dokter.data'),
                'consultationsStore' => $user->isDokter() ? route('dokter.consultations.store') : null,
                'consultationsBase' => $user->isDokter() ? url('/dokter/consultations') : null,
                'medicalRecordsStore' => $user->isDokter() ? route('dokter.medical-records.store') : null,
                'profile' => route('dokter.profile.update'),
                'schedulesBase' => url('/dokter/schedules'),
                'practiceSchedulesStore' => route('dokter.practice-schedules.store'),
                'practiceSchedulesBase' => url('/dokter/practice-schedules'),
                'logout' => route('logout'),
                'chat' => route('chat.index'),
                'home' => route('home'),
                'adminPanel' => $user->isAdmin() ? route('admin.dashboard') : null,
                'tabUrls' => [
                    'dashboard' => route('dokter.dashboard'),
                    'queue' => route('dokter.queue'),
                    'screenings' => route('dokter.screenings'),
                    'doctors' => route('dokter.schedules'),
                    'records' => route('dokter.records'),
                ],
            ],
            'petTypes' => DoctorConsultation::PET_TYPES,
            'urgencies' => DoctorConsultation::URGENCIES,
            'statuses' => DoctorConsultation::STATUSES,
            'visitTypes' => DoctorConsultation::VISIT_TYPES,
            'clinicRoomName' => PracticeSchedule::singleRoomName(),
            'daysMap' => PracticeSchedule::DAYS,
            'products' => $products->map(fn (Product $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'category' => $p->category,
                'price' => $p->price,
                'stock' => $p->stock,
            ])->values()->all(),
            'doctors' => $doctors->values()->all(),
            'practiceSchedules' => $practiceSchedules->map(fn (PracticeSchedule $s) => $s->toWorkspaceArray())->values()->all(),
            'pets' => $pets->map(fn (Pet $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'species' => $p->species,
                'breed' => $p->breed,
                'ageLabel' => $p->displayAge(),
                'weightKg' => $p->weight_kg,
                'ownerName' => $p->owner?->name ?? '-',
                'allergies' => $p->allergies,
                'avatarUrl' => $p->avatarUrl(),
                'avatarSource' => $p->avatarSource(),
            ])->values()->all(),
            'reservations' => $reservations->map(fn (Reservation $r) => $r->toWorkspaceArray())->values()->all(),
            'medicalRecords' => $user->isDokter() ? $medicalRecords->map(fn (MedicalRecord $m) => $m->toWorkspaceArray())->values()->all() : [],
            'consultations' => $consultations->map(fn (DoctorConsultation $c) => $this->formatConsultation($c))->values()->all(),
            'screenings' => $screenings->values()->all(),
            'notices' => $emergencyWaitingNotices->concat($screeningNotices)->values()->all(),
            'analytics' => [
                'currentYear' => $currentYear,
                'currentMonthIndex' => $now->month - 1,
                'waitingCount' => $waitingCount,
                'handlingCount' => $handlingCount,
                'scheduledCount' => $scheduledCount,
                'completedCount' => $completedCount,
                'totalConsultationsCount' => $totalConsultationsCount,
                'triageScore' => $triageScore,
                'emergencyCount' => $urgencyCounts[DoctorConsultation::URGENCY_DARURAT] ?? 0,
                'soonCount' => $urgencyCounts[DoctorConsultation::URGENCY_SEGERA] ?? 0,
                'monitorCount' => $urgencyCounts[DoctorConsultation::URGENCY_PANTAU] ?? 0,
                'todayConsultationsCount' => $todayConsultationsCount,
                'yesterdayConsultationsCount' => $yesterdayConsultationsCount,
                'monthConsultationsCount' => $monthConsultationsCount,
                'prevMonthConsultationsCount' => $prevMonthConsultationsCount,
                'screeningsCount' => $screenings->count(),
                'highPriorityScreeningsCount' => $highScreenings->count(),
                'availableDoctorsCount' => $doctors->where('isAvailable', true)->count(),
                'monthlyConsultations' => [
                    'cur' => $monthlyCur,
                    'prev' => $monthlyPrev,
                ],
                'heatmap' => $heatmap,
                'urgencyBreakdown' => $urgencyBreakdown,
                'dailyTrend' => $dailyTrend,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function formatUser(User $user, ?bool $hasProfilesTable = null): array
    {
        $hasProfilesTable ??= Schema::hasTable('doctor_profiles');
        $profile = $hasProfilesTable ? $user->doctorProfile()->first() : null;

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'roleLabel' => $user->isDokter() ? 'Dokter Hewan' : 'Administrator',
            'canEditAllSchedules' => $user->isAdmin(),
            'canRecordMedicalNotes' => $user->isDokter(),
            'profile' => [
                'title' => $profile?->title ?? ($user->isDokter() ? 'Dokter Hewan Praktisi' : 'Supervisor Klinik'),
                'sipNumber' => $profile?->sip_number ?? '',
                'specialization' => $profile?->specialization ?? 'Kucing & Anjing (Umum)',
                'practiceDays' => $profile?->practice_days ?? 'Senin – Sabtu',
                'practiceHours' => $profile?->practice_hours ?? '08:00 – 13:00 WIB',
                'roomName' => PracticeSchedule::singleRoomName(),
                'isAvailable' => $profile ? (bool) $profile->is_available : true,
                'bio' => $profile?->bio ?? '',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function formatConsultation(DoctorConsultation $consultation): array
    {
        $now = now();
        $created = $consultation->created_at ?? $now;

        $hasMessagesTable = Schema::hasTable('consultation_messages');

        return [
            'id' => $consultation->id,
            'queueCode' => $consultation->queue_code,
            'customerId' => $consultation->customer_id,
            'petId' => $consultation->pet_id,
            'doctorId' => $consultation->doctor_id,
            'customerName' => $consultation->customer_name,
            'doctorName' => $consultation->doctor?->name ?? 'Belum ditugaskan',
            'petName' => $consultation->pet?->name ?? $consultation->pet_name,
            'petType' => $consultation->pet?->species ?? $consultation->pet_type,
            'petAvatarUrl' => $consultation->pet
                ? $consultation->pet->avatarUrl()
                : Pet::resolvePoolAvatar(
                    (string) ($consultation->pet_type ?? 'Kucing'),
                    (string) ($consultation->pet_name ?? ''),
                    null,
                    null,
                    (int) $consultation->id
                )['url'],
            'petAge' => $consultation->pet_age ?? $consultation->pet?->displayAge(),
            'urgency' => $consultation->urgency,
            'status' => $consultation->status,
            'visitType' => $consultation->visit_type,
            'scheduledAt' => $consultation->scheduled_at?->format('Y-m-d\TH:i'),
            'scheduledAtLabel' => $consultation->scheduled_at?->format('d M Y, H:i'),
            'complaint' => $consultation->complaint,
            'doctorNotes' => $consultation->doctor_notes,
            'actionPlan' => $consultation->action_plan,
            'recommendedProductId' => $consultation->recommended_product_id,
            'recommendedProductName' => $consultation->recommendedProduct?->name,
            'recommendedProductPrice' => $consultation->recommendedProduct?->price,
            'recommendedDosage' => $consultation->recommended_dosage,
            'handledAtLabel' => $consultation->handled_at?->format('d M Y, H:i'),
            'statusUpdatedAtLabel' => ($consultation->status_updated_at ?? $consultation->updated_at)?->format('d M Y, H:i'),
            'messages' => $hasMessagesTable
                ? $consultation->messages->map(fn (ConsultationMessage $m) => $m->toWorkspaceArray())->values()->all()
                : [],
            'createdAtLabel' => $created->format('d M Y, H:i'),
            'placedMinutes' => (int) max(0, $created->diffInMinutes($now)),
            'hue' => $this->hueFor($consultation->pet_name.$consultation->customer_name),
        ];
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function loadDoctors(User $currentUser, bool $hasProfilesTable): Collection
    {
        $doctorUsers = User::query()
            ->where('role', User::ROLE_DOKTER)
            ->orderBy('name')
            ->get();

        if ($hasProfilesTable) {
            $doctorUsers->load('doctorProfile');
        }

        if ($doctorUsers->isEmpty() && $currentUser->isAdmin()) {
            return collect([
                [
                    'id' => $currentUser->id,
                    'name' => $currentUser->name,
                    'email' => $currentUser->email,
                    'title' => 'Supervisor Klinik (Pratinjau)',
                    'sipNumber' => 'Belum diatur',
                    'specialization' => 'Kucing & Anjing (Umum)',
                    'practiceDays' => 'Senin – Sabtu',
                    'practiceHours' => '08:00 – 13:00 WIB',
                    'roomName' => PracticeSchedule::singleRoomName(),
                    'isAvailable' => true,
                    'bio' => 'Jalankan seeder dokter untuk menambahkan akun dokter praktik secara penuh.',
                    'hue' => $this->hueFor($currentUser->name),
                ],
            ]);
        }

        return $doctorUsers->map(function (User $doc) use ($hasProfilesTable) {
            $profile = $hasProfilesTable ? $doc->doctorProfile : null;

            return [
                'id' => $doc->id,
                'name' => $doc->name,
                'email' => $doc->email,
                'title' => $profile?->title ?? 'Dokter Hewan Praktisi',
                'sipNumber' => $profile?->sip_number ?: 'Belum diatur',
                'specialization' => $profile?->specialization ?? 'Kucing & Anjing (Umum)',
                'practiceDays' => $profile?->practice_days ?? 'Senin – Sabtu',
                'practiceHours' => $profile?->practice_hours ?? '08:00 – 13:00 WIB',
                'roomName' => PracticeSchedule::singleRoomName(),
                'isAvailable' => $profile ? (bool) $profile->is_available : true,
                'bio' => $profile?->bio ?? '',
                'hue' => $this->hueFor($doc->name.$doc->email),
            ];
        });
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function loadAiScreenings($now): Collection
    {
        if (! Schema::hasTable('chat_messages')) {
            return collect();
        }

        $grouped = ChatMessage::query()
            ->with('user:id,name,email,role')
            ->orderByDesc('id')
            ->take(250)
            ->get()
            ->reverse()
            ->groupBy('user_id');

        return $grouped->map(function (Collection $msgs, $userId) use ($now) {
            $owner = $msgs->first()?->user;
            if (! $owner) {
                return null;
            }

            $userMsgs = $msgs->where('role', ChatMessage::ROLE_USER)->values();
            $modelMsgs = $msgs->where('role', ChatMessage::ROLE_MODEL)->values();

            $latestUrgency = 'UMUM';
            foreach ($modelMsgs->reverse() as $m) {
                $u = $m->urgencyLevel();
                if ($u) {
                    $latestUrgency = $u;
                    break;
                }
            }

            $lastMsg = $msgs->last();
            $lastUserMsg = $userMsgs->last();
            $lastModelMsg = $modelMsgs->last();
            $updated = $lastMsg?->created_at ?? $now;

            return [
                'customerId' => (int) $userId,
                'customerName' => $owner->name,
                'customerEmail' => $owner->email,
                'latestUrgency' => $latestUrgency,
                'latestComplaint' => $lastUserMsg?->content ?? '',
                'latestComplaintSnippet' => Str::limit((string) ($lastUserMsg?->content ?? 'Konsultasi umum'), 140),
                'latestReplySnippet' => Str::limit((string) ($lastModelMsg?->content ?? ''), 150),
                'messagesCount' => $msgs->count(),
                'updatedAtLabel' => $updated->format('d M Y, H:i'),
                'updatedMinutes' => (int) max(0, $updated->diffInMinutes($now)),
                'hue' => $this->hueFor($owner->name.$owner->email),
                'messages' => $msgs->take(-16)->values()->map(fn (ChatMessage $m) => [
                    'id' => $m->id,
                    'role' => $m->role,
                    'content' => $m->content,
                    'urgency' => $m->urgencyLevel(),
                    'timeLabel' => $m->created_at?->format('d M, H:i') ?? '',
                ])->all(),
            ];
        })->filter()->sortBy('updatedMinutes')->values();
    }

    private function hueFor(string $seed): int
    {
        return self::HUES[abs(crc32($seed)) % count(self::HUES)];
    }
}
