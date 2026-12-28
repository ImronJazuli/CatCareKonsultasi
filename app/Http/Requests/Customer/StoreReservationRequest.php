<?php

namespace App\Http\Requests\Customer;

use App\Models\Pet;
use App\Models\PracticeSchedule;
use App\Models\Reservation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCustomer() ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('consultation_id') === '') {
            $this->merge(['consultation_id' => null]);
        }
        if (is_string($this->input('complaint_summary'))) {
            $trimmed = trim((string) $this->input('complaint_summary'));
            $this->merge(['complaint_summary' => $trimmed === '' ? null : $trimmed]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'pet_id' => ['required', 'integer'],
            'schedule_id' => ['required', 'integer'],
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'consultation_id' => ['nullable', 'integer'],
            'complaint_summary' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'pet_id.required' => 'Pilih hewan peliharaan yang akan diperiksa.',
            'schedule_id.required' => 'Pilih jadwal praktik dokter terlebih dahulu.',
            'scheduled_date.required' => 'Pilih tanggal kunjungan.',
            'scheduled_date.after_or_equal' => 'Tanggal kunjungan minimal hari ini.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $user = $this->user();
            $pet = Pet::query()->find((int) $this->input('pet_id'));
            if (! $pet || $pet->user_id !== $user?->id) {
                $validator->errors()->add('pet_id', 'Hewan peliharaan tidak ditemukan pada akun Anda.');

                return;
            }

            $schedule = PracticeSchedule::query()->with('doctor')->find((int) $this->input('schedule_id'));
            if (! $schedule || ! $schedule->is_active) {
                $validator->errors()->add('schedule_id', 'Slot jadwal praktik tidak tersedia atau sedang nonaktif.');

                return;
            }

            $date = Carbon::parse((string) $this->input('scheduled_date'));
            if ((int) $date->dayOfWeekIso !== (int) $schedule->day_of_week) {
                $validator->errors()->add(
                    'scheduled_date',
                    "Tanggal yang dipilih bukan hari {$schedule->dayLabel()}. Pilih tanggal pada hari {$schedule->dayLabel()}."
                );

                return;
            }

            $existingCount = Reservation::query()
                ->where('schedule_id', $schedule->id)
                ->whereDate('scheduled_at', $date->toDateString())
                ->where('status', '!=', Reservation::STATUS_CANCELLED)
                ->count();

            if ($existingCount >= $schedule->quota) {
                $validator->errors()->add(
                    'scheduled_date',
                    "Kuota pada sesi {$schedule->doctor?->name} ({$schedule->dayLabel()}, {$schedule->timeRangeLabel()}) tanggal {$date->format('d M Y')} sudah penuh."
                );
            }
        });
    }
}
