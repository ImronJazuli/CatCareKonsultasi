<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\StoreConsultationRequest;
use App\Http\Requests\Doctor\UpdateConsultationRequest;
use App\Http\Requests\Doctor\UpdateDoctorProfileRequest;
use App\Models\DoctorConsultation;
use App\Models\DoctorProfile;
use App\Models\User;
use App\Services\DoctorWorkspaceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(Request $request, DoctorWorkspaceService $workspace): View
    {
        return view('dokter.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'dashboard',
            ]),
        ]);
    }

    public function queue(Request $request, DoctorWorkspaceService $workspace): View
    {
        return view('dokter.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'queue',
            ]),
        ]);
    }

    public function screenings(Request $request, DoctorWorkspaceService $workspace): View
    {
        return view('dokter.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'screenings',
            ]),
        ]);
    }

    public function schedules(Request $request, DoctorWorkspaceService $workspace): View
    {
        return view('dokter.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'doctors',
            ]),
        ]);
    }

    public function data(Request $request, DoctorWorkspaceService $workspace): JsonResponse
    {
        return response()->json($workspace->buildPayload($request->user()));
    }

    public function storeConsultation(StoreConsultationRequest $request, DoctorWorkspaceService $workspace): JsonResponse
    {
        abort_unless($request->user()?->isDokter(), 403, 'Pencatatan klinis dan rekam medis hanya dapat dilakukan oleh Dokter Hewan.');

        if (! Schema::hasTable('doctor_consultations')) {
            return response()->json([
                'message' => 'Tabel konsultasi dokter belum dimigrasi. Jalankan php artisan migrate terlebih dahulu.',
            ], 503);
        }

        $validated = $request->validated();
        $user = $request->user();
        $status = $validated['status'] ?? DoctorConsultation::STATUS_MENUNGGU;

        $consultation = DoctorConsultation::create([
            'queue_code' => DoctorConsultation::generateQueueCode(),
            'customer_id' => $validated['customer_id'] ?? null,
            'doctor_id' => $validated['doctor_id'] ?? ($user->isDokter() ? $user->id : null),
            'customer_name' => trim($validated['customer_name']),
            'pet_name' => trim($validated['pet_name']),
            'pet_type' => $validated['pet_type'],
            'pet_age' => isset($validated['pet_age']) ? trim((string) $validated['pet_age']) : null,
            'urgency' => $validated['urgency'],
            'status' => $status,
            'visit_type' => $validated['visit_type'],
            'scheduled_at' => $validated['scheduled_at'] ?? null,
            'complaint' => trim($validated['complaint']),
            'doctor_notes' => isset($validated['doctor_notes']) ? trim((string) $validated['doctor_notes']) : null,
            'action_plan' => isset($validated['action_plan']) ? trim((string) $validated['action_plan']) : null,
            'recommended_product_id' => $validated['recommended_product_id'] ?? null,
            'recommended_dosage' => isset($validated['recommended_dosage']) ? trim((string) $validated['recommended_dosage']) : null,
            'handled_at' => $status !== DoctorConsultation::STATUS_MENUNGGU || ! empty($validated['doctor_notes'])
                ? now()
                : null,
        ]);

        $consultation->load(['customer', 'doctor', 'recommendedProduct']);

        return response()->json([
            'message' => "Konsultasi {$consultation->queue_code} berhasil dicatat.",
            'consultation' => $workspace->formatConsultation($consultation),
            'dashboard' => $workspace->buildPayload($user, ['initialTab' => 'queue']),
        ], 201);
    }

    public function updateConsultation(
        UpdateConsultationRequest $request,
        DoctorConsultation $consultation,
        DoctorWorkspaceService $workspace,
    ): JsonResponse {
        abort_unless($request->user()?->isDokter(), 403, 'Pencatatan klinis dan rekam medis hanya dapat dilakukan oleh Dokter Hewan.');

        $validated = $request->validated();
        $user = $request->user();

        $doctorId = array_key_exists('doctor_id', $validated)
            ? $validated['doctor_id']
            : ($consultation->doctor_id ?? ($user->isDokter() ? $user->id : null));

        $consultation->fill([
            'doctor_id' => $doctorId,
            'urgency' => $validated['urgency'] ?? $consultation->urgency,
            'status' => $validated['status'],
            'scheduled_at' => $validated['scheduled_at'] ?? null,
            'doctor_notes' => isset($validated['doctor_notes']) ? trim((string) $validated['doctor_notes']) : null,
            'action_plan' => isset($validated['action_plan']) ? trim((string) $validated['action_plan']) : null,
            'recommended_product_id' => $validated['recommended_product_id'] ?? null,
            'recommended_dosage' => isset($validated['recommended_dosage']) ? trim((string) $validated['recommended_dosage']) : null,
        ]);

        if ($validated['status'] !== DoctorConsultation::STATUS_MENUNGGU && ! $consultation->handled_at) {
            $consultation->handled_at = now();
        }

        $consultation->save();
        $consultation->load(['customer', 'doctor', 'recommendedProduct']);

        return response()->json([
            'message' => "Catatan klinis {$consultation->queue_code} berhasil diperbarui.",
            'consultation' => $workspace->formatConsultation($consultation),
            'dashboard' => $workspace->buildPayload($user, ['initialTab' => 'queue']),
        ]);
    }

    public function updateProfile(UpdateDoctorProfileRequest $request, DoctorWorkspaceService $workspace): JsonResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if (Schema::hasTable('doctor_profiles')) {
            DoctorProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'title' => isset($validated['title']) ? trim((string) $validated['title']) : null,
                    'sip_number' => isset($validated['sip_number']) ? trim((string) $validated['sip_number']) : null,
                    'specialization' => trim($validated['specialization']),
                    'practice_days' => trim($validated['practice_days']),
                    'practice_hours' => trim($validated['practice_hours']),
                    'room_name' => trim($validated['room_name']),
                    'is_available' => (bool) $validated['is_available'],
                    'bio' => isset($validated['bio']) ? trim((string) $validated['bio']) : null,
                ],
            );
        }

        return response()->json([
            'message' => 'Profil & jadwal praktik dokter berhasil diperbarui.',
            'user' => $workspace->formatUser($user),
            'dashboard' => $workspace->buildPayload($user, ['initialTab' => 'doctors']),
        ]);
    }

    public function updateSchedule(
        Request $request,
        User $doctorUser,
        DoctorWorkspaceService $workspace,
    ): JsonResponse {
        $actor = $request->user();
        abort_unless($actor->isAdmin() || $actor->id === $doctorUser->id, 403);

        if (! Schema::hasTable('doctor_profiles')) {
            return response()->json([
                'message' => 'Tabel profil dokter belum dimigrasi.',
            ], 503);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'nullable', 'string', 'max:80'],
            'sip_number' => ['sometimes', 'nullable', 'string', 'max:80'],
            'specialization' => ['sometimes', 'required', 'string', 'max:120'],
            'practice_days' => ['sometimes', 'required', 'string', 'max:120'],
            'practice_hours' => ['sometimes', 'required', 'string', 'max:80'],
            'room_name' => ['sometimes', 'required', 'string', 'max:60'],
            'is_available' => ['sometimes', 'required', 'boolean'],
            'bio' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ]);

        $profile = DoctorProfile::firstOrNew(['user_id' => $doctorUser->id]);
        $profile->fill($validated);
        if (! $profile->exists) {
            $profile->specialization ??= 'Kucing & Anjing (Umum)';
            $profile->practice_days ??= 'Senin – Sabtu';
            $profile->practice_hours ??= '09:00 – 17:00 WIB';
            $profile->room_name ??= 'Poli Hewan 1';
            $profile->is_available ??= true;
        }
        $profile->save();

        return response()->json([
            'message' => "Jadwal praktik {$doctorUser->name} diperbarui.",
            'dashboard' => $workspace->buildPayload($actor, ['initialTab' => 'doctors']),
        ]);
    }

    public function requestFromCustomer(Request $request): JsonResponse|RedirectResponse
    {
        if (! Schema::hasTable('doctor_consultations')) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Layanan antrian dokter belum aktif (tabel konsultasi belum dimigrasi).',
                ], 503);
            }

            return back()->with('error', 'Layanan antrian dokter belum tersedia.');
        }

        $validated = $request->validate([
            'pet_name' => ['required', 'string', 'max:80'],
            'pet_type' => ['required', 'string', Rule::in(DoctorConsultation::PET_TYPES)],
            'pet_age' => ['nullable', 'string', 'max:60'],
            'urgency' => ['nullable', 'string', Rule::in(DoctorConsultation::URGENCIES)],
            'visit_type' => ['nullable', 'string', Rule::in(DoctorConsultation::VISIT_TYPES)],
            'scheduled_at' => ['nullable', 'date'],
            'complaint' => ['required', 'string', 'max:2000'],
        ]);

        $user = $request->user();

        $consultation = DoctorConsultation::create([
            'queue_code' => DoctorConsultation::generateQueueCode(),
            'customer_id' => $user->id,
            'customer_name' => $user->name,
            'pet_name' => trim($validated['pet_name']),
            'pet_type' => $validated['pet_type'],
            'pet_age' => isset($validated['pet_age']) ? trim((string) $validated['pet_age']) : null,
            'urgency' => $validated['urgency'] ?? DoctorConsultation::URGENCY_PANTAU,
            'status' => DoctorConsultation::STATUS_MENUNGGU,
            'visit_type' => $validated['visit_type'] ?? 'Janji Klinik',
            'scheduled_at' => $validated['scheduled_at'] ?? null,
            'complaint' => trim($validated['complaint']),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Permintaan konsultasi {$consultation->queue_code} terkirim ke dokter.",
                'queue_code' => $consultation->queue_code,
            ], 201);
        }

        return back()->with('success', "Permintaan konsultasi {$consultation->queue_code} berhasil dikirim ke antrian dokter.");
    }
}
