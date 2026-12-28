<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationLog extends Model
{
    use HasFactory;

    public const STATUS_SENT = 'sent';

    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'user_id',
        'recipient_email',
        'channel',
        'event_type',
        'subject',
        'status',
        'error_message',
        'related_type',
        'related_id',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function toWorkspaceArray(): array
    {
        return [
            'id' => $this->id,
            'userId' => $this->user_id,
            'recipientName' => $this->user?->name ?? $this->recipient_email,
            'recipientEmail' => $this->recipient_email,
            'channel' => $this->channel,
            'eventType' => $this->event_type,
            'subject' => $this->subject,
            'status' => $this->status,
            'errorMessage' => $this->error_message,
            'relatedType' => $this->related_type,
            'relatedId' => $this->related_id,
            'sentAtLabel' => ($this->sent_at ?? $this->created_at)?->format('d M Y, H:i') ?? '-',
        ];
    }
}
