<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'debt_id', 'user_id', 'reference_no',
        'amount', 'direction', 'payment_method', 'payment_date', 'note',
    ];

    protected $casts = [
        'amount'       => 'decimal:2',
        'payment_date' => 'datetime',
    ];

    public function debt(): BelongsTo { return $this->belongsTo(Debt::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}