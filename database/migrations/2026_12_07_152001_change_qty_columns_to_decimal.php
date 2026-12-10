<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE `products` MODIFY COLUMN `stock_qty` DECIMAL(10,2) NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE `sale_items` MODIFY COLUMN `qty` DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE `purchase_items` MODIFY COLUMN `qty` DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE `stock_movements` MODIFY COLUMN `qty` DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE `stock_movements` MODIFY COLUMN `stock_before` DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE `stock_movements` MODIFY COLUMN `stock_after` DECIMAL(10,2) NOT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE `products` MODIFY COLUMN `stock_qty` INT NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE `sale_items` MODIFY COLUMN `qty` INT NOT NULL');
        DB::statement('ALTER TABLE `purchase_items` MODIFY COLUMN `qty` INT NOT NULL');
        DB::statement('ALTER TABLE `stock_movements` MODIFY COLUMN `qty` INT NOT NULL');
        DB::statement('ALTER TABLE `stock_movements` MODIFY COLUMN `stock_before` INT NOT NULL');
        DB::statement('ALTER TABLE `stock_movements` MODIFY COLUMN `stock_after` INT NOT NULL');
    }
};
