<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosOldStockFirstTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.key' => 'base64:'.base64_encode(str_repeat('a', 32))]);
    }

    public function test_sale_uses_old_stock_before_new_stock(): void
    {
        $user = User::create([
            'name' => 'Cashier',
            'email' => 'cashier@example.test',
            'password' => 'password',
            'role' => 'cashier',
        ]);
        $category = Category::create(['name' => 'Materials']);
        $customer = Customer::create(['name' => 'Customer']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Cement',
            'unit' => 'bag',
            'cost_price' => 5,
            'sell_price' => 10,
            'stock_qty' => 8,
            'stock_old_qty' => 5,
            'stock_new_qty' => 3,
            'stock_alert' => 2,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->postJson(route('sales.store'), [
            'customer_id' => $customer->id,
            'items' => [
                ['product_id' => $product->id, 'qty' => 6, 'price' => 10],
            ],
            'paid_amount' => 60,
            'payment_method' => 'cash',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_qty' => 2,
            'stock_old_qty' => 0,
            'stock_new_qty' => 2,
        ]);
    }

    public function test_purchase_adds_received_quantity_to_new_stock(): void
    {
        $user = User::create([
            'name' => 'Stock Keeper',
            'email' => 'stockkeeper@example.test',
            'password' => 'password',
            'role' => 'stock_keeper',
        ]);
        $category = Category::create(['name' => 'Materials']);
        $supplier = Supplier::create(['name' => 'Supplier']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Cement',
            'unit' => 'bag',
            'cost_price' => 5,
            'sell_price' => 10,
            'stock_qty' => 8,
            'stock_old_qty' => 5,
            'stock_new_qty' => 3,
            'stock_alert' => 2,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('purchases.store'), [
            'supplier_id' => $supplier->id,
            'items' => [
                ['product_id' => $product->id, 'qty' => 4, 'cost_price' => 5],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_qty' => 12,
            'stock_old_qty' => 5,
            'stock_new_qty' => 7,
        ]);
    }
}
