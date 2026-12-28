<?php

namespace App\Http\Requests\Customer;

use App\Models\Pet;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCustomer() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $steril = $this->input('is_sterilized');
        if ($steril === '' || $steril === 'unknown' || $steril === null) {
            $this->merge(['is_sterilized' => null]);
        }

        if ($this->input('weight_kg') === '') {
            $this->merge(['weight_kg' => null]);
        }

        if ($this->input('birth_date') === '') {
            $this->merge(['birth_date' => null]);
        }

        foreach (['name', 'breed', 'color_markings', 'age_text', 'microchip_number', 'vaccine_history', 'allergies', 'medical_notes'] as $field) {
            $val = $this->input($field);
            if (is_string($val)) {
                $trimmed = trim($val);
                $this->merge([$field => $trimmed === '' ? null : $trimmed]);
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'species' => ['required', 'string', Rule::in(config('catcare.allowed_pet_types', Pet::SPECIES))],
            'breed' => ['nullable', 'string', 'max:80'],
            'gender' => ['nullable', 'string', Rule::in(Pet::GENDERS)],
            'color_markings' => ['nullable', 'string', 'max:80'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'age_text' => ['nullable', 'string', 'max:60'],
            'weight_kg' => ['nullable', 'numeric', 'min:0.05', 'max:120'],
            'is_sterilized' => ['nullable', 'boolean'],
            'microchip_number' => ['nullable', 'string', 'max:60'],
            'vaccination_status' => ['required', 'string', Rule::in(array_keys(Pet::VACCINATION_LABELS))],
            'vaccine_history' => ['nullable', 'string', 'max:1000'],
            'allergies' => ['nullable', 'string', 'max:1000'],
            'medical_notes' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama hewan wajib diisi.',
            'species.in' => 'Jenis hewan saat ini hanya mendukung Kucing dan Anjing.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'weight_kg.min' => 'Berat badan minimal 0.05 kg.',
            'weight_kg.max' => 'Berat badan maksimal 120 kg.',
            'vaccination_status.in' => 'Status vaksinasi tidak valid.',
            'photo.image' => 'File foto hewan harus berupa gambar yang valid.',
            'photo.mimes' => 'Format foto hewan yang didukung hanya JPG, JPEG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto hewan maksimal 2 MB.',
        ];
    }
}
