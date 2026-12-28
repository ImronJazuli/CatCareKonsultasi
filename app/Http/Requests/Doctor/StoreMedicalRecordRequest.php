<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Foundation\Http\FormRequest;

class StoreMedicalRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isDokter() ?? false;
    }

    protected function prepareForValidation(): void
    {
        foreach (['consultation_id', 'reservation_id', 'weight_kg', 'temperature_c'] as $nullableNum) {
            if ($this->input($nullableNum) === '') {
                $this->merge([$nullableNum => null]);
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'pet_id' => ['required', 'integer', 'exists:pets,id'],
            'consultation_id' => ['nullable', 'integer', 'exists:doctor_consultations,id'],
            'reservation_id' => ['nullable', 'integer', 'exists:reservations,id'],
            'examination_notes' => ['required', 'string', 'max:3000'],
            'diagnosis' => ['required', 'string', 'max:3000'],
            'treatment_action' => ['required', 'string', 'max:3000'],
            'weight_kg' => ['nullable', 'numeric', 'min:0.05', 'max:120'],
            'temperature_c' => ['nullable', 'numeric', 'min:30', 'max:45'],
            'prescriptions' => ['nullable', 'array', 'max:15'],
            'prescriptions.*.medicine_name' => ['required_with:prescriptions', 'string', 'max:150'],
            'prescriptions.*.dosage' => ['required_with:prescriptions', 'string', 'max:120'],
            'prescriptions.*.frequency' => ['nullable', 'string', 'max:80'],
            'prescriptions.*.duration' => ['nullable', 'string', 'max:80'],
            'prescriptions.*.instructions' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'pet_id.required' => 'Pasien hewan wajib dipilih.',
            'examination_notes.required' => 'Hasil pemeriksaan fisik/klinis wajib diisi.',
            'diagnosis.required' => 'Diagnosis dokter wajib diisi.',
            'treatment_action.required' => 'Tindakan medis wajib diisi.',
            'prescriptions.*.medicine_name.required_with' => 'Nama obat pada baris resep wajib diisi.',
            'prescriptions.*.dosage.required_with' => 'Dosis obat pada baris resep wajib diisi.',
        ];
    }
}
