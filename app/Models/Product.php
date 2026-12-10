<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'code', 'name', 'unit',
        'cost_price', 'sell_price', 'stock_qty', 'stock_alert',
        'image', 'is_active',
    ];

    protected $casts = [
        'cost_price'  => 'decimal:2',
        'sell_price'  => 'decimal:2',
        'stock_qty'   => 'decimal:2',
        'stock_alert' => 'integer',
        'is_active'   => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }
}