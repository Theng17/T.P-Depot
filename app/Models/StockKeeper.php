<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockKeeper extends Model
{
    protected $fillable = [
        'user_id', 'keeper_code', 'warehouse_zone',
        'shift', 'can_approve_purchase', 'max_purchase_amount', 'hired_date', 'note',
    ];

    protected $casts = [
        'can_approve_purchase' => 'boolean',
        'max_purchase_amount'  => 'decimal:2',
        'hired_date'           => 'date',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function purchases(): HasMany { return $this->hasMany(Purchase::class); }
}