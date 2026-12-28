<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationMessage extends Model
{
    use HasFactory;

    public const SENDER_CUSTOMER = 'customer';

    public const SENDER_DOKTER = 'dokter';

    protected $fillable = [
        'consultation_id',
        'sender_id',
        'sender_role',
        'message',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(DoctorConsultation::class, 'consultation_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * @return array<string, mixed>
     */
    public function toWorkspaceArray(): array
    {
        return [
            'id' => $this->id,
            'consultationId' => $this->consultation_id,
            'senderId' => $this->sender_id,
            'senderRole' => $this->sender_role,
            'senderName' => $this->sender?->name ?? ($this->sender_role === self::SENDER_DOKTER ? 'Dokter Hewan' : 'Customer'),
            'message' => $this->message,
            'readAt' => $this->read_at?->toIso8601String(),
            'timeLabel' => $this->created_at?->format('d M Y, H:i') ?? '',
        ];
    }
}
