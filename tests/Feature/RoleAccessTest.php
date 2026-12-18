<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_protected_routes(): void
    {
        $this->get('/chat')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/pos')->assertRedirect('/login');
        $this->get('/admin/products')->assertRedirect('/login');
    }

    public function test_newly_registered_user_is_assigned_customer_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Pemilik Kucing',
            'email' => 'baru@catcare.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin', // attempted privilege escalation must be ignored
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('email', 'baru@catcare.test')->firstOrFail();
        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
    }

    public function test_role_cannot_be_mass_assigned_via_model_or_profile_update(): void
    {
        // 1. Model mass assignment must ignore 'role'
        $created = User::create([
            'name' => 'Mass Assign Probe',
            'email' => 'probe@catcare.test',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
        ]);
        $created->refresh();
        $this->assertSame(User::ROLE_CUSTOMER, $created->role);

        $created->fill(['name' => 'Updated Name', 'role' => User::ROLE_ADMIN])->save();
        $this->assertSame(User::ROLE_CUSTOMER, $created->fresh()->role);

        // 2. HTTP PATCH /profile with extra 'role' parameter must keep 'customer'
        $response = $this->actingAs($created)->patch('/profile', [
            'name' => 'Nama Baru',
            'email' => 'probe@catcare.test',
            'role' => User::ROLE_ADMIN,
        ]);

        $response->assertRedirect('/profile');
        $this->assertSame(User::ROLE_CUSTOMER, $created->fresh()->role);
    }

    public function test_customer_cannot_access_admin_routes(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)->get('/admin')->assertForbidden();
        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($customer)->get('/admin/products')->assertForbidden();
        $this->actingAs($customer)->get('/admin/pos')->assertForbidden();
        $this->actingAs($customer)->get('/admin/transactions')->assertForbidden();
        $this->actingAs($customer)->post('/admin/products', [])->assertForbidden();
        $this->actingAs($customer)->post('/admin/pos', [])->assertForbidden();
    }

    public function test_customer_can_access_dashboard_and_chat(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)->get('/dashboard')->assertOk();
        $this->actingAs($customer)->get('/chat')->assertOk();
    }

    public function test_admin_can_access_admin_pages_and_chat(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/products')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/chat')->assertOk();

        // Saat pos_enabled=false (default TA), rute POS & transaksi terblokir
        $this->actingAs($admin)->get('/admin/pos')->assertForbidden();
        $this->actingAs($admin)->get('/admin/transactions')->assertForbidden();

        // Saat pos_enabled=true, admin kembali dapat membuka POS & transaksi
        config(['catcare.pos_enabled' => true]);
        $this->actingAs($admin)->get('/admin/pos')->assertOk();
        $this->actingAs($admin)->get('/admin/transactions')->assertOk();
    }
}
