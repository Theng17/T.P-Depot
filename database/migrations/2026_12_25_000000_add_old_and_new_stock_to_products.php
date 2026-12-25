<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('stock_old_qty', 10, 2)->default(0);
            $table->decimal('stock_new_qty', 10, 2)->default(0);
        });

        DB::table('products')->update([
            'stock_old_qty' => DB::raw('stock_qty'),
        ]);
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['stock_old_qty', 'stock_new_qty']);
        });
    }
};
