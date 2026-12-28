<?php

namespace App\Http\Requests\Admin;

use App\Models\ChatbotReference;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreChatbotReferenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('urgency_hint') === '') {
            $this->merge(['urgency_hint' => null]);
        }

        foreach (['title', 'category', 'keywords', 'content'] as $field) {
            $val = $this->input($field);
            if (is_string($val)) {
                $trimmed = trim($val);
                $this->merge([$field => $trimmed === '' && $field === 'keywords' ? null : $trimmed]);
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'pet_type' => ['required', 'string', Rule::in(ChatbotReference::PET_TYPES)],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'content' => ['required', 'string', 'max:4000'],
            'urgency_hint' => ['nullable', 'string', Rule::in(ChatbotReference::URGENCY_HINTS)],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul rujukan wajib diisi.',
            'category.required' => 'Kategori rujukan wajib diisi.',
            'pet_type.in' => 'Lingkup hewan hanya Kucing, Anjing, atau Kucing & Anjing.',
            'content.required' => 'Isi panduan rujukan wajib diisi.',
        ];
    }
}
