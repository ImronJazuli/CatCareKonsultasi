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

    public const ROLE_DOKTER = 'dokter';

    public const ROLE_CUSTOMER = 'customer';

    public const ROLES = [
        self::ROLE_CUSTOMER,
        self::ROLE_DOKTER,
        self::ROLE_ADMIN,
    ];

    public const ACTIVE_ROLES = self::ROLES;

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

    public function canAccessKasir(): bool
    {
        return (bool) config('catcare.pos_enabled', true) && $this->isAdmin();
    }

    public function canAccessAdminWorkspace(): bool
    {
        return $this->isAdmin();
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

    public function pets(): HasMany
    {
        return $this->hasMany(Pet::class);
    }

    public function practiceSchedules(): HasMany
    {
        return $this->hasMany(PracticeSchedule::class, 'doctor_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'customer_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'customer_id');
    }
}
