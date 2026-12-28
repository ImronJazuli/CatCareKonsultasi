<?php

namespace Database\Factories;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pet>
 */
class PetFactory extends Factory
{
    public function definition(): array
    {
        $species = fake()->randomElement(Pet::SPECIES);

        return [
            'user_id' => User::factory()->customer(),
            'name' => fake()->firstName(),
            'species' => $species,
            'breed' => fake()->randomElement(Pet::COMMON_BREEDS[$species]),
            'gender' => fake()->randomElement(Pet::GENDERS),
            'color_markings' => fake()->randomElement(['Putih Polos', 'Oranye Tabby', 'Cokelat Emas', 'Calico', 'Hitam Putih']),
            'birth_date' => now()->subMonths(fake()->numberBetween(4, 60))->toDateString(),
            'age_text' => null,
            'weight_kg' => fake()->randomFloat(2, 1.5, 22.0),
            'is_sterilized' => fake()->boolean(),
            'microchip_number' => null,
            'vaccination_status' => fake()->randomElement(array_keys(Pet::VACCINATION_LABELS)),
            'vaccine_history' => $species === 'Kucing' ? 'FVRCP, Rabies' : 'DHPP, Rabies',
            'allergies' => null,
            'medical_notes' => null,
        ];
    }
}
