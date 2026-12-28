<?php

namespace App\Http\Requests\Customer;

use App\Models\Pet;

class UpdatePetRequest extends StorePetRequest
{
    public function authorize(): bool
    {
        $pet = $this->route('pet');

        return ($this->user()?->isCustomer() ?? false)
            && $pet instanceof Pet
            && $pet->user_id === $this->user()->id;
    }
}
