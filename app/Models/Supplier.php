<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = [
        'name', 'phone', 'email', 'address',
        'balance', 'last_payment_date', 'total_purchased', 'note',
    ];

    protected $casts = [
        'balance'           => 'decimal:2',
        'total_purchased'   => 'decimal:2',
        'last_payment_date' => 'datetime',
    ];

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }
}