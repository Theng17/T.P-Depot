<?php

namespace Tests\Unit;

use App\Models\Product;
use PHPUnit\Framework\TestCase;

class ProductStockTest extends TestCase
{
    public function test_sales_consume_old_stock_before_new_stock(): void
    {
        $product = new Product([
            'stock_qty' => 8,
            'stock_old_qty' => 5,
            'stock_new_qty' => 3,
        ]);

        $product->consumeStock(6);

        $this->assertSame('0.00', $product->stock_old_qty);
        $this->assertSame('2.00', $product->stock_new_qty);
        $this->assertSame('2.00', $product->stock_qty);
    }

    public function test_receiving_and_manual_total_adjustments_keep_stock_buckets_in_sync(): void
    {
        $product = new Product([
            'stock_qty' => 8,
            'stock_old_qty' => 5,
            'stock_new_qty' => 3,
        ]);

        $product->receiveNewStock(4);
        $this->assertSame('12.00', $product->stock_qty);
        $this->assertSame('7.00', $product->stock_new_qty);

        $product->setStockTotal(6);
        $this->assertSame('6.00', $product->stock_qty);
        $this->assertSame('5.00', $product->stock_old_qty);
        $this->assertSame('1.00', $product->stock_new_qty);
    }
}
