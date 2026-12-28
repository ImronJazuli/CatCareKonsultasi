<?php

namespace App\Http\Requests\Doctor;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDoctorProfileRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'title' => ['nullable', 'string', 'max:80'],
            'sip_number' => ['nullable', 'string', 'max:80'],
            'specialization' => ['required', 'string', 'max:120'],
            'practice_days' => ['required', 'string', 'max:120'],
            'practice_hours' => ['required', 'string', 'max:80'],
            'room_name' => ['sometimes', 'nullable', 'string', 'max:80'],
            'is_available' => ['required', 'boolean'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
