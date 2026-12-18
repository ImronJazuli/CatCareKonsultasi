<?php

namespace App\Http\Requests\Doctor;

use App\Models\DoctorConsultation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canAccessDokter() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['nullable', 'integer', 'exists:users,id'],
            'doctor_id' => ['nullable', 'integer', 'exists:users,id'],
            'customer_name' => ['required', 'string', 'max:120'],
            'pet_name' => ['required', 'string', 'max:80'],
            'pet_type' => ['required', 'string', Rule::in(DoctorConsultation::PET_TYPES)],
            'pet_age' => ['nullable', 'string', 'max:60'],
            'urgency' => ['required', 'string', Rule::in(DoctorConsultation::URGENCIES)],
            'status' => ['nullable', 'string', Rule::in(DoctorConsultation::STATUSES)],
            'visit_type' => ['required', 'string', Rule::in(DoctorConsultation::VISIT_TYPES)],
            'scheduled_at' => ['nullable', 'date'],
            'complaint' => ['required', 'string', 'max:2000'],
            'doctor_notes' => ['nullable', 'string', 'max:3000'],
            'action_plan' => ['nullable', 'string', 'max:3000'],
            'recommended_product_id' => ['nullable', 'integer', 'exists:products,id'],
            'recommended_dosage' => ['nullable', 'string', 'max:160'],
        ];
    }
}
