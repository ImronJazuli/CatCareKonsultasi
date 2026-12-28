<?php

namespace Tests\Feature;

use App\Models\Pet;
use App\Models\PracticeSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_dashboard_with_registered_pets_and_clinic_schedule(): void
    {
        $customer = User::factory()->customer()->create(['name' => 'Rina Putri']);
        $dokter = User::factory()->dokter()->create(['name' => 'drh. Nadia Putri']);

        Pet::factory()->create([
            'user_id' => $customer->id,
            'name' => 'Mochi',
            'species' => 'Kucing',
            'breed' => 'Persian',
            'weight_kg' => 3.75,
            'allergies' => 'Protein ayam',
        ]);

        PracticeSchedule::create([
            'doctor_id' => $dokter->id,
            'day_of_week' => 1,
            'start_time' => '08:00:00',
            'end_time' => '13:00:00',
            'room_name' => PracticeSchedule::singleRoomName(),
            'quota' => 8,
            'is_active' => true,
        ]);

        $response = $this->actingAs($customer)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Mochi')
            ->assertSee('Kucing')
            ->assertSee(PracticeSchedule::singleRoomName())
            ->assertSee('drh. Nadia Putri');
    }

    public function test_customer_can_create_update_filter_and_delete_pet_with_clinical_fields(): void
    {
        $customer = User::factory()->customer()->create();

        // Create pet with full clinical intake data
        $createRes = $this->actingAs($customer)->post(route('pets.store'), [
            'name' => 'Cimoy',
            'species' => 'Kucing',
            'breed' => 'British Shorthair',
            'gender' => 'Betina',
            'color_markings' => 'Abu-abu biru',
            'birth_date' => now()->subYears(2)->toDateString(),
            'weight_kg' => '4.25',
            'is_sterilized' => '1',
            'microchip_number' => 'ID-900111222333',
            'vaccination_status' => 'lengkap',
            'vaccine_history' => 'FVRCP + Rabies 2026',
            'allergies' => 'Sensitif antibiotik tertentu',
            'medical_notes' => 'Pernah flu ringan tahun lalu',
        ]);

        $createRes->assertRedirect(route('pets.index'));

        $pet = Pet::query()->where('user_id', $customer->id)->where('name', 'Cimoy')->firstOrFail();
        $this->assertSame('British Shorthair', $pet->breed);
        $this->assertSame(4.25, (float) $pet->weight_kg);
        $this->assertTrue($pet->is_sterilized);
        $this->assertSame('Sudah Steril', $pet->sterilizationLabel());
        $this->assertSame('4.25 kg', $pet->weightLabel());
        $this->assertStringContainsString('2 tahun', $pet->displayAge());

        // Filter on /pets
        Pet::factory()->create([
            'user_id' => $customer->id,
            'name' => 'Bruno',
            'species' => 'Anjing',
        ]);

        $this->actingAs($customer)
            ->get(route('pets.index', ['species' => 'Kucing', 'q' => 'Cimoy']))
            ->assertOk()
            ->assertSee('Cimoy')
            ->assertDontSee('Bruno');

        // Update pet
        $updateRes = $this->actingAs($customer)->patch(route('pets.update', $pet), [
            'name' => 'Cimoy Junior',
            'species' => 'Kucing',
            'weight_kg' => '4.5',
            'vaccination_status' => 'lengkap',
            'allergies' => 'Debu dan pakan ikan laut',
        ]);

        $updateRes->assertRedirect(route('pets.index'));
        $this->assertDatabaseHas('pets', [
            'id' => $pet->id,
            'name' => 'Cimoy Junior',
            'allergies' => 'Debu dan pakan ikan laut',
        ]);

        // Delete pet
        $deleteRes = $this->actingAs($customer)->delete(route('pets.destroy', $pet));
        $deleteRes->assertRedirect(route('pets.index'));
        $this->assertDatabaseMissing('pets', ['id' => $pet->id]);
    }

    public function test_pet_species_only_accepts_kucing_and_anjing(): void
    {
        $customer = User::factory()->customer()->create();

        $res = $this->actingAs($customer)->postJson(route('pets.store'), [
            'name' => 'Milo',
            'species' => 'Kelinci',
            'vaccination_status' => 'belum',
        ]);

        $res->assertStatus(422)
            ->assertJsonValidationErrors(['species']);
    }

    public function test_customer_cannot_modify_another_customers_pet_and_non_customer_is_forbidden(): void
    {
        $owner = User::factory()->customer()->create();
        $otherCustomer = User::factory()->customer()->create();
        $dokter = User::factory()->dokter()->create();
        $admin = User::factory()->admin()->create();

        $pet = Pet::factory()->create(['user_id' => $owner->id, 'name' => 'Snowy']);

        $this->actingAs($otherCustomer)
            ->patch(route('pets.update', $pet), [
                'name' => 'Diubah Paksa',
                'species' => 'Kucing',
                'vaccination_status' => 'belum',
            ])
            ->assertStatus(403);

        $this->actingAs($otherCustomer)
            ->delete(route('pets.destroy', $pet))
            ->assertStatus(403);

        $this->actingAs($dokter)->get(route('pets.index'))->assertStatus(403);
        $this->actingAs($admin)->get(route('pets.index'))->assertStatus(403);
    }
}
