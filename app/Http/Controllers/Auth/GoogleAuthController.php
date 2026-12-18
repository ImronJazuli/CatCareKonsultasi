<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return redirect()->route('login')->withErrors([
                'email' => 'Login Google belum dikonfigurasi pada server (GOOGLE_CLIENT_ID / GOOGLE_CLIENT_SECRET kosong).',
            ]);
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            Log::warning('Google OAuth callback gagal diproses.', [
                'exception' => class_basename($e),
            ]);

            return redirect()->route('login')->withErrors([
                'email' => 'Gagal memproses login Google. Silakan coba lagi.',
            ]);
        }

        $googleId = trim((string) $googleUser->getId());
        $email = strtolower(trim((string) $googleUser->getEmail()));
        $name = trim((string) $googleUser->getName());

        if ($googleId === '' || $email === '') {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Google tidak menyertakan alamat email yang valid.',
            ]);
        }

        $user = User::query()
            ->where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            if (! $user->isCustomer()) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Login Google hanya tersedia untuk akun Customer. Akun staf atau dokter wajib masuk dengan email dan kata sandi.',
                ]);
            }

            if (! $user->isActive()) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Anda sedang dinonaktifkan oleh Administrator.',
                ]);
            }

            if (! $user->google_id) {
                $user->google_id = $googleId;
            }
            if (! $user->email_verified_at) {
                $user->email_verified_at = now();
            }
            $user->save();
        } else {
            $user = new User([
                'name' => $name !== '' ? Str::limit($name, 255, '') : Str::before($email, '@'),
                'email' => $email,
                'password' => Hash::make(Str::random(40)),
            ]);
            $user->role = User::ROLE_CUSTOMER;
            $user->google_id = $googleId;
            $user->is_active = true;
            $user->email_verified_at = now();
            $user->save();

            event(new Registered($user));
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
