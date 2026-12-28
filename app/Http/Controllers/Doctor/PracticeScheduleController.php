<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\StorePracticeScheduleRequest;
use App\Http\Requests\Doctor\UpdatePracticeScheduleRequest;
use App\Models\PracticeSchedule;
use App\Models\User;
use App\Services\AdminWorkspaceService;
use App\Services\DoctorWorkspaceService;
use App\Services\PracticeScheduleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PracticeScheduleController extends Controller
{
    public function store(
        StorePracticeScheduleRequest $request,
        PracticeScheduleService $scheduleService,
        DoctorWorkspaceService $doctorWorkspace,
        AdminWorkspaceService $adminWorkspace,
    ): JsonResponse {
        if (! Schema::hasTable('practice_schedules')) {
            return response()->json([
                'message' => 'Tabel slot jadwal praktik belum dimigrasi.',
            ], 503);
        }

        $validated = $request->validated();
        $actor = $request->user();
        $doctor = User::query()->findOrFail((int) $validated['doctor_id']);

        $schedule = PracticeSchedule::create([
            'doctor_id' => $doctor->id,
            'day_of_week' => (int) $validated['day_of_week'],
            'start_time' => PracticeSchedule::normalizeTimeString((string) $validated['start_time']),
            'end_time' => PracticeSchedule::normalizeTimeString((string) $validated['end_time']),
            'room_name' => PracticeSchedule::singleRoomName(),
            'quota' => (int) $validated['quota'],
            'is_active' => (bool) $validated['is_active'],
            'notes' => $validated['notes'] ?? null,
        ]);

        $scheduleService->syncDoctorProfileSummary($doctor);

        return response()->json([
            'message' => "Slot praktik {$doctor->name} ({$schedule->dayLabel()}, {$schedule->timeRangeLabel()}) ditambahkan di ".PracticeSchedule::singleRoomName().'.',
            'schedule' => $schedule->fresh('doctor')->toWorkspaceArray(),
            'dashboard' => $this->buildWorkspacePayload($request, $doctorWorkspace, $adminWorkspace),
        ], 201);
    }

    public function update(
        UpdatePracticeScheduleRequest $request,
        PracticeSchedule $schedule,
        PracticeScheduleService $scheduleService,
        DoctorWorkspaceService $doctorWorkspace,
        AdminWorkspaceService $adminWorkspace,
    ): JsonResponse {
        if (! Schema::hasTable('practice_schedules')) {
            return response()->json([
                'message' => 'Tabel slot jadwal praktik belum dimigrasi.',
            ], 503);
        }

        $validated = $request->validated();
        $previousDoctorId = $schedule->doctor_id;
        $doctor = User::query()->findOrFail((int) $validated['doctor_id']);

        $schedule->update([
            'doctor_id' => $doctor->id,
            'day_of_week' => (int) $validated['day_of_week'],
            'start_time' => PracticeSchedule::normalizeTimeString((string) $validated['start_time']),
            'end_time' => PracticeSchedule::normalizeTimeString((string) $validated['end_time']),
            'room_name' => PracticeSchedule::singleRoomName(),
            'quota' => (int) $validated['quota'],
            'is_active' => (bool) $validated['is_active'],
            'notes' => $validated['notes'] ?? null,
        ]);

        $scheduleService->syncDoctorProfileSummary($doctor);
        if ($previousDoctorId !== $doctor->id) {
            $prevDoctor = User::query()->find($previousDoctorId);
            if ($prevDoctor) {
                $scheduleService->syncDoctorProfileSummary($prevDoctor);
            }
        }

        return response()->json([
            'message' => "Slot praktik {$schedule->dayLabel()} ({$schedule->timeRangeLabel()}) berhasil diperbarui.",
            'schedule' => $schedule->fresh('doctor')->toWorkspaceArray(),
            'dashboard' => $this->buildWorkspacePayload($request, $doctorWorkspace, $adminWorkspace),
        ]);
    }

    public function destroy(
        Request $request,
        PracticeSchedule $schedule,
        PracticeScheduleService $scheduleService,
        DoctorWorkspaceService $doctorWorkspace,
        AdminWorkspaceService $adminWorkspace,
    ): JsonResponse {
        $actor = $request->user();
        abort_unless($actor && ($actor->isAdmin() || $schedule->doctor_id === $actor->id), 403);

        $label = "{$schedule->dayLabel()} ({$schedule->timeRangeLabel()})";
        $doctor = $schedule->doctor;

        $schedule->delete();

        if ($doctor) {
            $scheduleService->syncDoctorProfileSummary($doctor);
        }

        return response()->json([
            'message' => "Slot praktik {$label} telah dihapus.",
            'dashboard' => $this->buildWorkspacePayload($request, $doctorWorkspace, $adminWorkspace),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildWorkspacePayload(
        Request $request,
        DoctorWorkspaceService $doctorWorkspace,
        AdminWorkspaceService $adminWorkspace,
    ): array {
        $actor = $request->user();
        $scope = (string) ($request->input('workspace', $request->query('workspace', 'dokter')));

        if ($scope === 'admin' && $actor->isAdmin()) {
            return $adminWorkspace->buildPayload($actor, ['initialTab' => 'schedules']);
        }

        return $doctorWorkspace->buildPayload($actor, ['initialTab' => 'doctors']);
    }
}
