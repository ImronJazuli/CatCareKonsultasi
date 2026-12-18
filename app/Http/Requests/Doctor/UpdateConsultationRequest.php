<?php

namespace App\Http\Requests\Doctor;

use App\Models\DoctorConsultation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateConsultationRequest extends FormRequest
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
            'doctor_id' => ['nullable', 'integer', 'exists:users,id'],
            'urgency' => ['sometimes', 'required', 'string', Rule::in(DoctorConsultation::URGENCIES)],
            'status' => ['required', 'string', Rule::in(DoctorConsultation::STATUSES)],
            'scheduled_at' => ['nullable', 'date'],
            'doctor_notes' => ['nullable', 'string', 'max:3000'],
            'action_plan' => ['nullable', 'string', 'max:3000'],
            'recommended_product_id' => ['nullable', 'integer', 'exists:products,id'],
            'recommended_dosage' => ['nullable', 'string', 'max:160'],
        ];
    }
}
