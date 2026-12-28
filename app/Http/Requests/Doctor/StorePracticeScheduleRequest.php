<?php

namespace App\Http\Requests\Doctor;

use App\Models\PracticeSchedule;
use App\Models\User;
use App\Services\PracticeScheduleService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePracticeScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        $actor = $this->user();
        if (! $actor || ! $actor->canAccessDokter()) {
            return false;
        }

        if ($actor->isAdmin()) {
            return true;
        }

        $requestedDoctorId = $this->input('doctor_id');

        return $requestedDoctorId === null || (int) $requestedDoctorId === $actor->id;
    }

    protected function prepareForValidation(): void
    {
        $actor = $this->user();
        if ($actor && $actor->isDokter() && ! $this->filled('doctor_id')) {
            $this->merge(['doctor_id' => $actor->id]);
        }

        foreach (['start_time', 'end_time'] as $field) {
            $val = $this->input($field);
            if (is_string($val)) {
                $trimmed = trim($val);
                // Normalize HH:MM:SS -> HH:MM if supplied with seconds
                if (preg_match('/^(\d{2}:\d{2}):\d{2}$/', $trimmed, $m) === 1) {
                    $trimmed = $m[1];
                }
                $this->merge([$field => $trimmed]);
            }
        }

        if ($this->has('notes') && is_string($this->input('notes'))) {
            $trimmed = trim((string) $this->input('notes'));
            $this->merge(['notes' => $trimmed === '' ? null : $trimmed]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $actor = $this->user();

        return [
            'doctor_id' => $actor && $actor->isAdmin()
                ? ['required', 'integer', Rule::exists('users', 'id')->where('role', User::ROLE_DOKTER)]
                : ['required', 'integer', Rule::in([$actor?->id ?? 0])],
            'day_of_week' => ['required', 'integer', Rule::in(array_keys(PracticeSchedule::DAYS))],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'quota' => ['required', 'integer', 'min:1', 'max:50'],
            'is_active' => ['required', 'boolean'],
            'notes' => ['nullable', 'string', 'max:160'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'doctor_id.exists' => 'Dokter Hewan tidak ditemukan.',
            'day_of_week.in' => 'Hari praktik tidak valid.',
            'start_time.date_format' => 'Format jam mulai harus JJ:MM (mis. 08:00).',
            'end_time.date_format' => 'Format jam selesai harus JJ:MM (mis. 13:00).',
            'end_time.after' => 'Jam selesai harus lebih akhir daripada jam mulai.',
            'quota.min' => 'Kuota pasien minimal 1.',
            'quota.max' => 'Kuota pasien maksimal 50 per sesi.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->hasAny(['day_of_week', 'start_time', 'end_time'])) {
                return;
            }

            if (! $this->boolean('is_active', true)) {
                return;
            }

            $ignoreId = $this->ignoredScheduleId();
            $conflict = app(PracticeScheduleService::class)->findActiveConflict(
                (int) $this->input('day_of_week'),
                (string) $this->input('start_time'),
                (string) $this->input('end_time'),
                $ignoreId,
            );

            if ($conflict) {
                $doctorName = $conflict->doctor?->name ?? 'Dokter lain';
                $roomName = PracticeSchedule::singleRoomName();
                $validator->errors()->add(
                    'start_time',
                    "Jadwal bentrok di {$roomName}: {$conflict->dayLabel()} ({$conflict->timeRangeLabel()}) sudah dipakai oleh {$doctorName}."
                );
            }
        });
    }

    protected function ignoredScheduleId(): ?int
    {
        return null;
    }
}
