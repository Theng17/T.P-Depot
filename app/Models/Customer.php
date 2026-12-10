<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Customer extends Model
{
    protected $fillable = [
        'customer_type_id',
        'name',              // ← ត្រូវប្រាកដមាន!
        'phone',
        'email',
        'address',
        'balance',
        'credit_limit',
        'last_payment_date',
        'total_purchased',
        'debt_status',
        'note',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'credit_limit' => 'decimal:2',
        'total_purchased' => 'decimal:2',
        'last_payment_date' => 'datetime',
    ];

    public function customerType(): BelongsTo
    {
        return $this->belongsTo(CustomerType::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function debts(): MorphMany
    {
        return $this->morphMany(Debt::class, 'debtor');
    }
}