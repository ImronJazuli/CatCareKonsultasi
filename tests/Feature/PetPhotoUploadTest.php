<?php

namespace Tests\Feature;

use App\Models\Pet;
use App\Models\Reservation;
use App\Models\User;
use App\Services\AdminWorkspaceService;
use App\Services\DoctorWorkspaceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PetPhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_pet_pool_avatar_is_deterministic_and_uses_real_unsplash_files(): void
    {
        $catA = Pet::resolvePoolAvatar('Kucing', 'Mochi', 'Orange Tabby', null, 1);
        $catB = Pet::resolvePoolAvatar('Kucing', 'Kuro', 'Kucing Hitam', 'Hitam', 2);
        $dogA = Pet::resolvePoolAvatar('Anjing', 'Bruno', 'Golden Retriever', null, 3);

        $this->assertStringContainsString('images/pets/unsplash/cat_', $catA['path']);
        $this->assertStringContainsString('images/pets/unsplash/cat_', $catB['path']);
        $this->assertStringContainsString('images/pets/unsplash/dog_', $dogA['path']);
        $this->assertNotSame($catA['path'], $catB['path']);
        $this->assertFileExists(public_path($catA['path']));
        $this->assertFileExists(public_path($catB['path']));
        $this->assertFileExists(public_path($dogA['path']));

        // Deterministic across repeated calls
        $this->assertSame($catA['url'], Pet::resolvePoolAvatar('Kucing', 'Mochi', 'Orange Tabby', null, 1)['url']);
    }

    public function test_customer_can_upload_replace_and_remove_pet_photo(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'email_verified_at' => now(),
        ]);

        // Upload on store
        $storeRes = $this->actingAs($customer)->post(route('pets.store'), [
            'name' => 'Mochi Foto',
            'species' => 'Kucing',
            'breed' => 'Persian',
            'vaccination_status' => 'lengkap',
            'photo' => UploadedFile::fake()->image('mochi.jpg', 400, 300),
        ]);

        $storeRes->assertRedirect(route('pets.index'));
        $pet = Pet::query()->where('name', 'Mochi Foto')->firstOrFail();
        $this->assertNotNull($pet->photo_path);
        Storage::disk('public')->assertExists($pet->photo_path);
        $this->assertSame('uploaded', $pet->avatarSource());

        $firstPath = $pet->photo_path;

        // Invalid non-image rejected
        $badRes = $this->actingAs($customer)->patch(route('pets.update', $pet), [
            'name' => 'Mochi Foto',
            'species' => 'Kucing',
            'vaccination_status' => 'lengkap',
            'photo' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
        ]);
        $badRes->assertSessionHasErrors('photo');

        // Remove photo back to auto Unsplash pool
        $rmRes = $this->actingAs($customer)->patch(route('pets.update', $pet), [
            'name' => 'Mochi Foto',
            'species' => 'Kucing',
            'breed' => 'Persian',
            'vaccination_status' => 'lengkap',
            'remove_photo' => '1',
        ]);
        $rmRes->assertRedirect(route('pets.index'));
        $pet->refresh();
        $this->assertNull($pet->photo_path);
        Storage::disk('public')->assertMissing($firstPath);
        $this->assertSame('pool', $pet->avatarSource());
    }

    public function test_admin_and_doctor_workspaces_expose_consistent_pet_avatar_url(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'email_verified_at' => now()]);
        $doctor = User::factory()->create(['role' => User::ROLE_DOKTER, 'email_verified_at' => now()]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER, 'email_verified_at' => now()]);

        $pet = Pet::create([
            'user_id' => $customer->id,
            'name' => 'Kiko',
            'species' => 'Anjing',
            'breed' => 'Corgi',
            'vaccination_status' => 'lengkap',
        ]);

        Reservation::create([
            'reservation_code' => 'RSV-TEST-AVATAR',
            'customer_id' => $customer->id,
            'pet_id' => $pet->id,
            'doctor_id' => $doctor->id,
            'scheduled_at' => now()->addDay(),
            'status' => Reservation::STATUS_CONFIRMED,
            'dp_amount' => 50000,
            'total_fee' => 150000,
            'dp_paid_at' => now(),
            'qr_token' => 'QR-TEST-AVATAR',
        ]);

        $adminPayload = app(AdminWorkspaceService::class)->buildPayload($admin);
        $docPayload = app(DoctorWorkspaceService::class)->buildPayload($doctor);

        $expected = $pet->avatarUrl();
        $this->assertSame($expected, $adminPayload['reservations'][0]['petAvatarUrl'] ?? null);
        $this->assertSame($expected, $docPayload['reservations'][0]['petAvatarUrl'] ?? null);
        $this->assertSame($expected, $docPayload['pets'][0]['avatarUrl'] ?? null);
    }
}
