<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerType extends Model
{
    protected $table = 'customer_type';

    protected $fillable = ['name', 'discount_pct', 'default_credit_limit'];

    protected $casts = [
        'discount_pct'         => 'decimal:2',
        'default_credit_limit' => 'decimal:2',
    ];

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }
}