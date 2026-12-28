<?php

namespace App\Services;

use App\Models\DoctorProfile;
use App\Models\PracticeSchedule;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class PracticeScheduleService
{
    public function findActiveConflict(
        int $dayOfWeek,
        string $startTime,
        string $endTime,
        ?int $ignoreScheduleId = null,
    ): ?PracticeSchedule {
        if (! Schema::hasTable('practice_schedules')) {
            return null;
        }

        $start = PracticeSchedule::normalizeTimeString($startTime);
        $end = PracticeSchedule::normalizeTimeString($endTime);

        return PracticeSchedule::query()
            ->with('doctor')
            ->where('day_of_week', $dayOfWeek)
            ->where('is_active', true)
            ->when($ignoreScheduleId !== null, fn ($q) => $q->where('id', '!=', $ignoreScheduleId))
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->orderBy('start_time')
            ->first();
    }

    public function syncDoctorProfileSummary(User $doctor): void
    {
        if (! $doctor->isDokter() || ! Schema::hasTable('doctor_profiles')) {
            return;
        }

        $singleRoom = PracticeSchedule::singleRoomName();

        $profile = DoctorProfile::firstOrCreate(
            ['user_id' => $doctor->id],
            [
                'specialization' => 'Kucing & Anjing (Umum)',
                'practice_days' => 'Senin – Sabtu',
                'practice_hours' => '09:00 – 17:00 WIB',
                'room_name' => $singleRoom,
                'is_available' => true,
            ],
        );

        $profile->room_name = $singleRoom;

        if (Schema::hasTable('practice_schedules')) {
            $activeSlots = PracticeSchedule::query()
                ->where('doctor_id', $doctor->id)
                ->where('is_active', true)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get();

            if ($activeSlots->isNotEmpty()) {
                $days = $activeSlots->pluck('day_of_week')->unique()->sort()->values()->all();
                $profile->practice_days = $this->formatDayList($days);

                $earliest = $activeSlots->sortBy('start_time')->first()->startTimeShort();
                $latest = $activeSlots->sortByDesc('end_time')->first()->endTimeShort();
                $profile->practice_hours = "{$earliest} – {$latest} WIB";
            }
        }

        $profile->save();
    }

    /**
     * @param  array<int, int>  $dayNumbers
     */
    public function formatDayList(array $dayNumbers): string
    {
        $unique = array_values(array_unique(array_filter(
            array_map('intval', $dayNumbers),
            fn (int $d) => isset(PracticeSchedule::DAYS[$d]),
        )));
        sort($unique);

        if ($unique === []) {
            return 'Belum ada slot aktif';
        }

        if (count($unique) >= 3 && ($unique[count($unique) - 1] - $unique[0] === count($unique) - 1)) {
            return PracticeSchedule::DAYS[$unique[0]].' – '.PracticeSchedule::DAYS[$unique[count($unique) - 1]];
        }

        return implode(', ', array_map(fn (int $d) => PracticeSchedule::DAYS[$d], $unique));
    }
}
