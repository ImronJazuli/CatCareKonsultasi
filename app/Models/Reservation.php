<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Reservation extends Model
{
    use HasFactory;

    public const STATUS_PENDING_DP = 'pending_dp';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_CHECKED_IN = 'checked_in';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING_DP,
        self::STATUS_CONFIRMED,
        self::STATUS_CHECKED_IN,
        self::STATUS_IN_PROGRESS,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED,
    ];

    protected $fillable = [
        'reservation_code',
        'customer_id',
        'pet_id',
        'doctor_id',
        'schedule_id',
        'consultation_id',
        'scheduled_at',
        'complaint_summary',
        'status',
        'dp_amount',
        'total_fee',
        'qr_token',
        'qr_issued_at',
        'dp_paid_at',
        'confirmed_at',
        'attended_at',
        'completed_at',
        'cancelled_at',
        'status_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'dp_amount' => 'integer',
            'total_fee' => 'integer',
            'qr_issued_at' => 'datetime',
            'dp_paid_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'attended_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'status_updated_at' => 'datetime',
        ];
    }

    public static function generateReservationCode(): string
    {
        return 'RSV-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
    }

    public static function calculateDefaultDp(?int $totalFee = null): int
    {
        $fee = $totalFee ?? (int) config('catcare.default_consultation_fee', 150000);
        $percentage = config('catcare.dp_percentage');

        if ($percentage !== null && (int) $percentage > 0) {
            $calculated = (int) round($fee * ((int) $percentage) / 100);

            return max(1000, min($fee, $calculated));
        }

        $fixedDp = (int) config('catcare.dp_amount', 50000);

        return max(1000, min($fee, $fixedDp));
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class, 'pet_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(PracticeSchedule::class, 'schedule_id');
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(DoctorConsultation::class, 'consultation_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->orderBy('id');
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class)->latest('id');
    }

    public function hasPaidDp(): bool
    {
        return $this->dp_paid_at !== null;
    }

    public function paidTotal(): int
    {
        if ($this->relationLoaded('payments')) {
            return (int) $this->payments
                ->where('status', Payment::STATUS_PAID)
                ->sum('amount');
        }

        return (int) $this->payments()
            ->where('status', Payment::STATUS_PAID)
            ->sum('amount');
    }

    public function remainingBalance(): int
    {
        return max(0, (int) $this->total_fee - $this->paidTotal());
    }

    public function hasPaidPelunasan(): bool
    {
        return $this->hasPaidDp() && $this->remainingBalance() === 0;
    }

    public function canShowQr(): bool
    {
        return $this->hasPaidDp() && ! empty($this->qr_token) && $this->status !== self::STATUS_CANCELLED;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_DP => 'Menunggu DP',
            self::STATUS_CONFIRMED => 'Terkonfirmasi (QR Terbit)',
            self::STATUS_CHECKED_IN => 'Hadir / Check-In',
            self::STATUS_IN_PROGRESS => 'Sedang Diperiksa',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => ucfirst((string) $this->status),
        };
    }

    /**
     * @return array<string, mixed>
     */
    public function toWorkspaceArray(): array
    {
        return [
            'id' => $this->id,
            'reservationCode' => $this->reservation_code,
            'customerId' => $this->customer_id,
            'customerName' => $this->customer?->name ?? 'Customer',
            'customerEmail' => $this->customer?->email ?? '',
            'petId' => $this->pet_id,
            'petName' => $this->pet?->name ?? '-',
            'petSpecies' => $this->pet?->species ?? '-',
            'petAvatarUrl' => $this->pet
                ? $this->pet->avatarUrl()
                : Pet::resolvePoolAvatar('Kucing', (string) ($this->reservation_code ?? 'pet'), null, null, (int) $this->id)['url'],
            'petAvatarSource' => $this->pet?->avatarSource() ?? 'pool',
            'doctorId' => $this->doctor_id,
            'doctorName' => $this->doctor?->name ?? 'Dokter Klinik',
            'roomName' => PracticeSchedule::singleRoomName(),
            'scheduleId' => $this->schedule_id,
            'scheduledAt' => $this->scheduled_at?->toIso8601String(),
            'scheduledAtLabel' => $this->scheduled_at?->format('d M Y, H:i') ?? '-',
            'complaintSummary' => $this->complaint_summary,
            'status' => $this->status,
            'statusLabel' => $this->statusLabel(),
            'dpAmount' => $this->dp_amount,
            'totalFee' => $this->total_fee,
            'paidTotal' => $this->paidTotal(),
            'remainingBalance' => $this->remainingBalance(),
            'hasPaidDp' => $this->hasPaidDp(),
            'hasPaidPelunasan' => $this->hasPaidPelunasan(),
            'qrToken' => $this->canShowQr() ? $this->qr_token : null,
            'qrIssuedAtLabel' => $this->qr_issued_at?->format('d M Y, H:i'),
            'dpPaidAtLabel' => $this->dp_paid_at?->format('d M Y, H:i'),
            'attendedAtLabel' => $this->attended_at?->format('d M Y, H:i'),
            'completedAtLabel' => $this->completed_at?->format('d M Y, H:i'),
            'statusUpdatedAtLabel' => ($this->status_updated_at ?? $this->updated_at)?->format('d M Y, H:i'),
        ];
    }
}
