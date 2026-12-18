<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_KASIR = 'kasir';

    public const ROLE_DOKTER = 'dokter';

    public const ROLE_CUSTOMER = 'customer';

    public const ACTIVE_ROLES = [
        self::ROLE_CUSTOMER,
        self::ROLE_DOKTER,
        self::ROLE_ADMIN,
    ];

    public const ALL_ROLES = [
        self::ROLE_CUSTOMER,
        self::ROLE_DOKTER,
        self::ROLE_ADMIN,
        self::ROLE_KASIR,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isKasir(): bool
    {
        return $this->role === self::ROLE_KASIR;
    }

    public function canAccessKasir(): bool
    {
        if (! config('catcare.pos_enabled', false)) {
            return false;
        }

        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_KASIR], true);
    }

    public function canAccessAdminWorkspace(): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return config('catcare.pos_enabled', false) && $this->isKasir();
    }

    public function isDokter(): bool
    {
        return $this->role === self::ROLE_DOKTER;
    }

    public function canAccessDokter(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_DOKTER], true);
    }

    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }

    public function isActive(): bool
    {
        return $this->is_active !== false;
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Administrator',
            self::ROLE_DOKTER => 'Dokter Hewan',
            self::ROLE_KASIR => 'Kasir',
            default => 'Customer',
        };
    }

    public function doctorProfile(): HasOne
    {
        return $this->hasOne(DoctorProfile::class);
    }

    public function doctorConsultations(): HasMany
    {
        return $this->hasMany(DoctorConsultation::class, 'doctor_id');
    }

    public function customerConsultations(): HasMany
    {
        return $this->hasMany(DoctorConsultation::class, 'customer_id');
    }

    public function chatMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
