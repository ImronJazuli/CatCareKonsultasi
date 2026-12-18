<?php

namespace App\Services;

use App\Models\ChatMessage;
use App\Models\DoctorConsultation;
use App\Models\DoctorProfile;
use App\Models\Product;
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
        $migrationReady = $hasProfilesTable && $hasConsultationsTable;

        $products = Schema::hasTable('products')
            ? Product::query()->orderByDesc('stock')->orderBy('name')->get()
            : collect();

        $doctors = $this->loadDoctors($user, $hasProfilesTable);

        $consultations = $hasConsultationsTable
            ? DoctorConsultation::query()
                ->with(['customer', 'doctor', 'recommendedProduct'])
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
            'storeName' => config('app.name', 'Cat Care Konsultasi'),
            'migrationReady' => $migrationReady,
            'initialTab' => $overrides['initialTab'] ?? 'dashboard',
            'user' => $this->formatUser($user, $hasProfilesTable),
            'urls' => [
                'data' => route('dokter.data'),
                'consultationsStore' => $user->isDokter() ? route('dokter.consultations.store') : null,
                'consultationsBase' => $user->isDokter() ? url('/dokter/consultations') : null,
                'profile' => route('dokter.profile.update'),
                'schedulesBase' => url('/dokter/schedules'),
                'logout' => route('logout'),
                'chat' => route('chat.index'),
                'home' => route('home'),
                'adminPanel' => $user->isAdmin() ? route('admin.dashboard') : null,
                'tabUrls' => [
                    'dashboard' => route('dokter.dashboard'),
                    'queue' => route('dokter.queue'),
                    'screenings' => route('dokter.screenings'),
                    'doctors' => route('dokter.schedules'),
                ],
            ],
            'petTypes' => DoctorConsultation::PET_TYPES,
            'urgencies' => DoctorConsultation::URGENCIES,
            'statuses' => DoctorConsultation::STATUSES,
            'visitTypes' => DoctorConsultation::VISIT_TYPES,
            'products' => $products->map(fn (Product $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'category' => $p->category,
                'price' => $p->price,
                'stock' => $p->stock,
            ])->values()->all(),
            'doctors' => $doctors->values()->all(),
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
                'practiceHours' => $profile?->practice_hours ?? '09:00 – 17:00 WIB',
                'roomName' => $profile?->room_name ?? 'Poli Hewan 1',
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

        return [
            'id' => $consultation->id,
            'queueCode' => $consultation->queue_code,
            'customerId' => $consultation->customer_id,
            'doctorId' => $consultation->doctor_id,
            'customerName' => $consultation->customer_name,
            'doctorName' => $consultation->doctor?->name ?? 'Belum ditugaskan',
            'petName' => $consultation->pet_name,
            'petType' => $consultation->pet_type,
            'petAge' => $consultation->pet_age,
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
                    'practiceHours' => '09:00 – 17:00 WIB',
                    'roomName' => 'Poli Hewan 1',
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
                'practiceHours' => $profile?->practice_hours ?? '09:00 – 17:00 WIB',
                'roomName' => $profile?->room_name ?? 'Poli Hewan 1',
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
