<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticeSchedule extends Model
{
    use HasFactory;

    public const DAYS = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    protected $fillable = [
        'doctor_id',
        'day_of_week',
        'start_time',
        'end_time',
        'room_name',
        'quota',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'quota' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public static function singleRoomName(): string
    {
        return (string) config('catcare.clinic_room_name', 'Ruang Pemeriksaan Klinik');
    }

    public static function normalizeTimeString(string $time): string
    {
        $trimmed = trim($time);
        if (preg_match('/^\d{2}:\d{2}$/', $trimmed) === 1) {
            return $trimmed.':00';
        }

        return $trimmed;
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function dayLabel(): string
    {
        return self::DAYS[$this->day_of_week] ?? 'Hari '.$this->day_of_week;
    }

    public function startTimeShort(): string
    {
        return substr((string) $this->start_time, 0, 5);
    }

    public function endTimeShort(): string
    {
        return substr((string) $this->end_time, 0, 5);
    }

    public function timeRangeLabel(): string
    {
        return "{$this->startTimeShort()} – {$this->endTimeShort()} WIB";
    }

    /**
     * @return array<string, mixed>
     */
    public function toWorkspaceArray(): array
    {
        return [
            'id' => $this->id,
            'doctorId' => $this->doctor_id,
            'doctorName' => $this->doctor?->name ?? 'Dokter Praktik',
            'dayOfWeek' => $this->day_of_week,
            'dayLabel' => $this->dayLabel(),
            'startTime' => $this->startTimeShort(),
            'endTime' => $this->endTimeShort(),
            'timeRangeLabel' => $this->timeRangeLabel(),
            'roomName' => self::singleRoomName(),
            'quota' => $this->quota,
            'isActive' => (bool) $this->is_active,
            'notes' => $this->notes,
        ];
    }
}
