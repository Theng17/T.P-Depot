<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Cement', 'Steel Rebars', 'Bricks & Blocks', 'Plumbing', 'Lumber'];
        $catIds = [];
        foreach ($categories as $name) {
            $catIds[$name] = Category::firstOrCreate(['name' => $name])->id;
        }

        $products = [
            ['Portland Cement (Grade 42.5)', 'CMT-425-001', 'Cement', 'Bags', 10, 12.50, 450, 100],
            ['Steel Rebar 12mm x 6m', 'STL-12M-089', 'Steel Rebars', 'Units', 40, 48.20, 85, 200],
            ['Facing Bricks (Red)', 'BRK-RED-500', 'Bricks & Blocks', 'Pcs', 0.40, 0.65, 5000, 1000],
            ['Industrial PVC Pipe 4"', 'PVC-4IN-012', 'Plumbing', 'Units', 18, 24.99, 12, 50],
            ['Structural Timber 2x4 (8ft)', 'WOD-2X4-08F', 'Lumber', 'Units', 6, 8.75, 320, 100],
        ];

        foreach ($products as $p) {
            Product::firstOrCreate(['code' => $p[1]], [
                'category_id' => $catIds[$p[2]],
                'name' => $p[0], 'unit' => $p[3],
                'cost_price' => $p[4], 'sell_price' => $p[5],
                'stock_qty' => $p[6], 'stock_alert' => $p[7],
            ]);
        }

        $this->command->info('✓ Products seeded!');
    }
}