<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends Model
{
    protected $fillable = [
        'reference_no', 'supplier_id', 'stock_keeper_id',
        'total', 'paid', 'debt', 'due_date', 'status', 'purchase_date', 'note',
    ];

    protected $casts = [
        'total'         => 'decimal:2',
        'paid'          => 'decimal:2',
        'debt'          => 'decimal:2',
        'due_date'      => 'date',
        'purchase_date' => 'datetime',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockKeeper(): BelongsTo
    {
        return $this->belongsTo(StockKeeper::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }
}