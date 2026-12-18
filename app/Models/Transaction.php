<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    public const PAYMENT_METHODS = [
        'Tunai',
        'QRIS',
        'E-Wallet',
        'M-Banking',
    ];

    protected $fillable = [
        'invoice_code',
        'user_id',
        'customer_name',
        'payment_method',
        'total_amount',
        'paid_amount',
        'change_amount',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'integer',
            'paid_amount' => 'integer',
            'change_amount' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }
}
