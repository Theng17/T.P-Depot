<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sale extends Model
{
    protected $fillable = [
        'invoice_no',
        'customer_id',
        'cashier_id',
        'tax_id',
        'subtotal',
        'discount',
        'total',
        'paid',
        'credit',
        'change_amount',
        'due_date',
        'is_written_off',
        'aging_bucket',
        'payment_method',
        'status',
        'sale_date',
        'note',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'paid' => 'decimal:2',
        'credit' => 'decimal:2',
        'change_amount' => 'decimal:2',
        'due_date' => 'date',
        'is_written_off' => 'boolean',
        'sale_date' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
    public function cashier(): BelongsTo
    {
        return $this->belongsTo(Cashier::class);
    }
    // ===== បន្ថែម relationship នេះ =====
    public function tax(): BelongsTo
    {
        return $this->belongsTo(Tax::class);
    }
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
    public function debt(): HasOne
    {
        return $this->hasOne(Debt::class);
    }
}