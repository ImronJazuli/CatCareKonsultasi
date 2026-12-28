<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
    public const ROLE_USER = 'user';
    public const ROLE_MODEL = 'model';

    protected $fillable = [
        'user_id',
        'pet_id',
        'role',
        'response_mode',
        'content',
        'reference_ids',
    ];

    protected function casts(): array
    {
        return [
            'reference_ids' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    /**
     * Extract urgency badge level (DARURAT|SEGERA|PANTAU) from model text.
     */
    public function urgencyLevel(): ?string
    {
        if ($this->role !== self::ROLE_MODEL) {
            return null;
        }

        if (preg_match('/Tingkat urgensi:\s*(DARURAT|SEGERA|PANTAU)/i', $this->content, $matches)) {
            return strtoupper($matches[1]);
        }

        return null;
    }
}
