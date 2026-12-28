<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'sip_number',
        'specialization',
        'practice_days',
        'practice_hours',
        'room_name',
        'is_available',
        'bio',
    ];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (DoctorProfile $profile): void {
            // Klinik hanya memiliki 1 ruang pemeriksaan tunggal.
            $profile->room_name = PracticeSchedule::singleRoomName();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
