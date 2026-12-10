<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cashier extends Model
{
    protected $fillable = [
        'user_id', 'cashier_code', 'pos_terminal', 'shift',
        'commission_rate', 'daily_sale_target', 'can_discount',
        'max_discount_pct', 'hired_date', 'note',
    ];

    protected $casts = [
        'commission_rate'   => 'decimal:2',
        'daily_sale_target' => 'decimal:2',
        'can_discount'      => 'boolean',
        'max_discount_pct'  => 'decimal:2',
        'hired_date'        => 'date',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function sales(): HasMany { return $this->hasMany(Sale::class); }
}