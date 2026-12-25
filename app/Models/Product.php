<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'code', 'name', 'unit',
        'cost_price', 'sell_price', 'stock_qty', 'stock_old_qty', 'stock_new_qty', 'stock_alert',
        'image', 'is_active',
    ];

    protected $casts = [
        'cost_price'  => 'decimal:2',
        'sell_price'  => 'decimal:2',
        'stock_qty'   => 'decimal:2',
        'stock_old_qty' => 'decimal:2',
        'stock_new_qty' => 'decimal:2',
        'stock_alert' => 'integer',
        'is_active'   => 'boolean',
    ];

    public function receiveNewStock(float $quantity): void
    {
        $this->stock_new_qty = round((float) $this->stock_new_qty + $quantity, 2);
        $this->stock_qty = round((float) $this->stock_qty + $quantity, 2);
    }

    public function consumeStock(float $quantity): void
    {
        $fromOldStock = min((float) $this->stock_old_qty, $quantity);
        $this->stock_old_qty = round((float) $this->stock_old_qty - $fromOldStock, 2);
        $this->stock_new_qty = round((float) $this->stock_new_qty - ($quantity - $fromOldStock), 2);
        $this->stock_qty = round((float) $this->stock_qty - $quantity, 2);
    }

    public function setStockTotal(float $quantity): void
    {
        $currentTotal = (float) $this->stock_old_qty + (float) $this->stock_new_qty;

        if ($quantity >= $currentTotal) {
            $this->stock_new_qty = round((float) $this->stock_new_qty + ($quantity - $currentTotal), 2);
        } else {
            $toRemove = $currentTotal - $quantity;
            $removedFromNew = min((float) $this->stock_new_qty, $toRemove);
            $this->stock_new_qty = round((float) $this->stock_new_qty - $removedFromNew, 2);
            $this->stock_old_qty = round((float) $this->stock_old_qty - ($toRemove - $removedFromNew), 2);
        }

        $this->stock_qty = round($quantity, 2);
    }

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