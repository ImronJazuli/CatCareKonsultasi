<?php

namespace Tests\Feature;

use App\Models\DoctorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_create_update_and_toggle_active_users(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk()
            ->assertSee('admin-workspace-root');

        // Tambah user dokter via JSON API
        $createRes = $this->actingAs($admin)->postJson('/admin/users', [
            'name' => 'drh. Sari Baru',
            'email' => 'sari.dokter@catcare.test',
            'phone' => '081234567890',
            'role' => User::ROLE_DOKTER,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_active' => true,
        ]);

        $createRes->assertCreated()
            ->assertJsonPath('managedUser.email', 'sari.dokter@catcare.test')
            ->assertJsonPath('managedUser.role', User::ROLE_DOKTER)
            ->assertJsonPath('managedUser.isActive', true)
            ->assertJsonPath('managedUser.isVerified', true);

        $created = User::where('email', 'sari.dokter@catcare.test')->firstOrFail();
        $this->assertNotNull($created->email_verified_at);
        $this->assertTrue(DoctorProfile::where('user_id', $created->id)->exists());

        // Ubah peran & nama
        $updateRes = $this->actingAs($admin)->patchJson("/admin/users/{$created->id}", [
            'name' => 'Sari Admin Baru',
            'email' => 'sari.dokter@catcare.test',
            'phone' => '089988776655',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $updateRes->assertOk()
            ->assertJsonPath('managedUser.name', 'Sari Admin Baru')
            ->assertJsonPath('managedUser.role', User::ROLE_ADMIN);

        $this->assertSame(User::ROLE_ADMIN, $created->fresh()->role);

        // Toggle nonaktifkan & aktifkan kembali
        $this->actingAs($admin)
            ->patchJson("/admin/users/{$created->id}/toggle-active")
            ->assertOk()
            ->assertJsonPath('managedUser.isActive', false);

        $this->assertFalse($created->fresh()->isActive());

        $this->actingAs($admin)
            ->patchJson("/admin/users/{$created->id}/toggle-active")
            ->assertOk()
            ->assertJsonPath('managedUser.isActive', true);

        $this->assertTrue($created->fresh()->isActive());
    }

    public function test_admin_cannot_assign_kasir_role_or_deactivate_self(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->postJson('/admin/users', [
            'name' => 'Kasir Ditolak',
            'email' => 'kasir.ditolak@catcare.test',
            'role' => User::ROLE_KASIR,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertStatus(422)->assertJsonValidationErrors('role');

        $this->actingAs($admin)->patchJson("/admin/users/{$admin->id}", [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => User::ROLE_CUSTOMER,
            'is_active' => false,
        ])->assertStatus(422)->assertJsonValidationErrors('role');

        $this->actingAs($admin)
            ->patchJson("/admin/users/{$admin->id}/toggle-active")
            ->assertStatus(422)
            ->assertJsonValidationErrors('user');

        $this->assertTrue($admin->fresh()->isActive());
        $this->assertSame(User::ROLE_ADMIN, $admin->fresh()->role);
    }

    public function test_deactivated_user_cannot_login_or_keep_access(): void
    {
        $customer = User::factory()->create([
            'is_active' => false,
        ]);

        $this->post('/login', [
            'email' => $customer->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->actingAs($customer)
            ->get('/dashboard')
            ->assertRedirect(route('login', absolute: false));

        $this->assertGuest();

        $this->actingAs($customer)
            ->postJson('/chat/send', ['message' => 'Halo'])
            ->assertForbidden();
    }

    public function test_non_admin_roles_cannot_access_user_management_endpoints(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $dokter = User::factory()->dokter()->create();
        $kasir = User::factory()->kasir()->create();
        $target = User::factory()->create();

        config(['catcare.pos_enabled' => true]);

        foreach ([$customer, $dokter, $kasir] as $user) {
            $this->actingAs($user)->get('/admin/users')->assertForbidden();
            $this->actingAs($user)->postJson('/admin/users', [])->assertForbidden();
            $this->actingAs($user)->patchJson("/admin/users/{$target->id}", [])->assertForbidden();
            $this->actingAs($user)->patchJson("/admin/users/{$target->id}/toggle-active")->assertForbidden();
        }
    }

    public function test_dp_amount_config_is_configurable_and_exposed_in_admin_data(): void
    {
        config(['catcare.dp_amount' => 75000]);

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->getJson('/admin/data')
            ->assertOk()
            ->assertJsonPath('dpAmount', 75000)
            ->assertJsonPath('posEnabled', false);
    }
}
