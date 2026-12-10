<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Widen first so existing 'seller' rows stay valid while the data is migrated.
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin', 'stock_keeper', 'seller', 'cashier') NOT NULL DEFAULT 'cashier'");

        DB::table('users')->where('role', 'seller')->update(['role' => 'cashier']);

        // Narrow to the final set — no more 'seller'.
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin', 'cashier', 'stock_keeper') NOT NULL DEFAULT 'cashier'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin', 'stock_keeper', 'seller', 'cashier') NOT NULL DEFAULT 'seller'");

        DB::table('users')->where('role', 'cashier')->update(['role' => 'seller']);

        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin', 'stock_keeper', 'seller') NOT NULL DEFAULT 'seller'");
    }
};
