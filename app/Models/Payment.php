<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory;

    public const TYPE_DP = 'dp';

    public const TYPE_PELUNASAN = 'pelunasan';

    public const TYPES = [
        self::TYPE_DP,
        self::TYPE_PELUNASAN,
    ];

    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_FAILED = 'failed';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_PAID,
        self::STATUS_FAILED,
        self::STATUS_EXPIRED,
        self::STATUS_CANCELLED,
    ];

    protected $fillable = [
        'payment_code',
        'reservation_id',
        'customer_id',
        'type',
        'amount',
        'payment_channel',
        'midtrans_order_id',
        'snap_token',
        'snap_redirect_url',
        'status',
        'paid_at',
        'expired_at',
        'verified_by',
        'verified_at',
        'verification_note',
        'gateway_payload',
        'status_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
            'expired_at' => 'datetime',
            'verified_at' => 'datetime',
            'gateway_payload' => 'array',
            'status_updated_at' => 'datetime',
        ];
    }

    public static function generatePaymentCode(): string
    {
        return 'PAY-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function typeLabel(): string
    {
        return $this->type === self::TYPE_DP ? 'Uang Muka (DP)' : 'Pelunasan';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PAID => 'Lunas',
            self::STATUS_PENDING => 'Menunggu Pembayaran',
            self::STATUS_FAILED => 'Gagal',
            self::STATUS_EXPIRED => 'Kedaluwarsa',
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
            'paymentCode' => $this->payment_code,
            'reservationId' => $this->reservation_id,
            'reservationCode' => $this->reservation?->reservation_code ?? '-',
            'customerName' => $this->customer?->name ?? '-',
            'type' => $this->type,
            'typeLabel' => $this->typeLabel(),
            'amount' => $this->amount,
            'paymentChannel' => $this->payment_channel,
            'midtransOrderId' => $this->midtrans_order_id,
            'status' => $this->status,
            'statusLabel' => $this->statusLabel(),
            'paidAtLabel' => $this->paid_at?->format('d M Y, H:i'),
            'verifiedByName' => $this->verifier?->name,
            'verifiedAtLabel' => $this->verified_at?->format('d M Y, H:i'),
            'verificationNote' => $this->verification_note,
            'statusUpdatedAtLabel' => ($this->status_updated_at ?? $this->updated_at)?->format('d M Y, H:i'),
            'createdAtLabel' => $this->created_at?->format('d M Y, H:i') ?? '-',
        ];
    }
}
