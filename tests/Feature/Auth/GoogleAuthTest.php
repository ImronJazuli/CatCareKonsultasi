<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.google.client_id' => 'test-google-client-id',
            'services.google.client_secret' => 'test-google-client-secret',
            'services.google.redirect' => 'http://127.0.0.1:8000/auth/google/callback',
        ]);
    }

    public function test_google_redirect_fails_gracefully_when_client_credentials_are_missing(): void
    {
        config([
            'services.google.client_id' => '',
            'services.google.client_secret' => '',
        ]);

        $this->get('/auth/google/redirect')
            ->assertRedirect(route('login', absolute: false))
            ->assertSessionHasErrors('email');
    }

    public function test_customer_can_register_and_login_via_google_socialite(): void
    {
        $socialUser = new SocialiteUser;
        $socialUser->map([
            'id' => 'google-uid-1001',
            'name' => 'Rina Google',
            'email' => 'rina.google@example.com',
        ]);

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn(Mockery::mock()->shouldReceive('user')->once()->andReturn($socialUser)->getMock());

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticated();

        $user = User::where('email', 'rina.google@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertSame('google-uid-1001', $user->google_id);
        $this->assertTrue($user->isActive());
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_existing_customer_links_google_id_and_marks_email_verified(): void
    {
        $customer = User::factory()->unverified()->create([
            'email' => 'lama@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $socialUser = new SocialiteUser;
        $socialUser->map([
            'id' => 'google-uid-2002',
            'name' => 'Pelanggan Lama',
            'email' => 'lama@example.com',
        ]);

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn(Mockery::mock()->shouldReceive('user')->once()->andReturn($socialUser)->getMock());

        $this->get('/auth/google/callback')
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($customer->fresh());
        $this->assertSame('google-uid-2002', $customer->fresh()->google_id);
        $this->assertNotNull($customer->fresh()->email_verified_at);
    }

    public function test_non_customer_roles_cannot_login_via_google_oauth(): void
    {
        foreach ([User::ROLE_ADMIN, User::ROLE_DOKTER, User::ROLE_KASIR] as $role) {
            $staff = User::factory()->create([
                'email' => "{$role}@catcare.test",
                'role' => $role,
            ]);

            $socialUser = new SocialiteUser;
            $socialUser->map([
                'id' => "google-{$role}",
                'name' => $staff->name,
                'email' => $staff->email,
            ]);

            Socialite::shouldReceive('driver')
                ->once()
                ->with('google')
                ->andReturn(Mockery::mock()->shouldReceive('user')->once()->andReturn($socialUser)->getMock());

            $this->get('/auth/google/callback')
                ->assertRedirect(route('login', absolute: false))
                ->assertSessionHasErrors('email');

            $this->assertGuest();
            $this->assertNull($staff->fresh()->google_id);
        }
    }

    public function test_deactivated_customer_cannot_login_via_google_oauth(): void
    {
        $customer = User::factory()->create([
            'email' => 'nonaktif@example.com',
            'role' => User::ROLE_CUSTOMER,
            'is_active' => false,
        ]);

        $socialUser = new SocialiteUser;
        $socialUser->map([
            'id' => 'google-uid-disabled',
            'name' => 'Akun Nonaktif',
            'email' => $customer->email,
        ]);

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn(Mockery::mock()->shouldReceive('user')->once()->andReturn($socialUser)->getMock());

        $this->get('/auth/google/callback')
            ->assertRedirect(route('login', absolute: false))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
