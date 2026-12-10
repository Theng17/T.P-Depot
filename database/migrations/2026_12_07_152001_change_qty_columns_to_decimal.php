<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function setColumnType(string $table, string $column, string $mysqlType, ?float $default = null): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            $defaultSql = $default === null ? '' : ' DEFAULT ' . $default;
            DB::statement("ALTER TABLE `$table` MODIFY COLUMN `$column` $mysqlType NOT NULL$defaultSql");

            return;
        }

        // sqlite/pgsql: let the schema builder rebuild the column.
        Schema::table($table, function (Blueprint $blueprint) use ($column, $default) {
            $col = $blueprint->decimal($column, 10, 2);
            if ($default !== null) {
                $col->default($default);
            }
            $col->change();
        });
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->setColumnType('products', 'stock_qty', 'DECIMAL(10,2)', 0);
        $this->setColumnType('sale_items', 'qty', 'DECIMAL(10,2)');
        $this->setColumnType('purchase_items', 'qty', 'DECIMAL(10,2)');
        $this->setColumnType('stock_movements', 'qty', 'DECIMAL(10,2)');
        $this->setColumnType('stock_movements', 'stock_before', 'DECIMAL(10,2)');
        $this->setColumnType('stock_movements', 'stock_after', 'DECIMAL(10,2)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE `products` MODIFY COLUMN `stock_qty` INT NOT NULL DEFAULT 0');
            DB::statement('ALTER TABLE `sale_items` MODIFY COLUMN `qty` INT NOT NULL');
            DB::statement('ALTER TABLE `purchase_items` MODIFY COLUMN `qty` INT NOT NULL');
            DB::statement('ALTER TABLE `stock_movements` MODIFY COLUMN `qty` INT NOT NULL');
            DB::statement('ALTER TABLE `stock_movements` MODIFY COLUMN `stock_before` INT NOT NULL');
            DB::statement('ALTER TABLE `stock_movements` MODIFY COLUMN `stock_after` INT NOT NULL');

            return;
        }

        Schema::table('products', fn(Blueprint $t) => $t->integer('stock_qty')->default(0)->change());
        Schema::table('sale_items', fn(Blueprint $t) => $t->integer('qty')->change());
        Schema::table('purchase_items', fn(Blueprint $t) => $t->integer('qty')->change());
        Schema::table('stock_movements', function (Blueprint $t) {
            $t->integer('qty')->change();
            $t->integer('stock_before')->change();
            $t->integer('stock_after')->change();
        });
    }
};
