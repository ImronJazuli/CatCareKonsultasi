<?php

namespace App\Http\Requests\Doctor;

use App\Models\PracticeSchedule;

class UpdatePracticeScheduleRequest extends StorePracticeScheduleRequest
{
    public function authorize(): bool
    {
        $actor = $this->user();
        $schedule = $this->route('schedule');

        if (! $actor || ! $actor->canAccessDokter() || ! $schedule instanceof PracticeSchedule) {
            return false;
        }

        if ($actor->isAdmin()) {
            return true;
        }

        return $schedule->doctor_id === $actor->id
            && (int) ($this->input('doctor_id', $schedule->doctor_id)) === $actor->id;
    }

    protected function prepareForValidation(): void
    {
        /** @var PracticeSchedule|null $schedule */
        $schedule = $this->route('schedule');

        if ($schedule instanceof PracticeSchedule) {
            $this->merge([
                'doctor_id' => $this->input('doctor_id', $schedule->doctor_id),
                'day_of_week' => $this->input('day_of_week', $schedule->day_of_week),
                'start_time' => $this->input('start_time', $schedule->startTimeShort()),
                'end_time' => $this->input('end_time', $schedule->endTimeShort()),
                'quota' => $this->input('quota', $schedule->quota),
                'is_active' => $this->has('is_active') ? $this->input('is_active') : $schedule->is_active,
                'notes' => $this->has('notes') ? $this->input('notes') : $schedule->notes,
            ]);
        }

        parent::prepareForValidation();
    }

    protected function ignoredScheduleId(): ?int
    {
        $schedule = $this->route('schedule');

        return $schedule instanceof PracticeSchedule ? $schedule->id : null;
    }
}
