<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Widen first so any existing 'transfer'/'check' rows stay valid while we migrate the data.
        DB::statement("ALTER TABLE `payments` MODIFY COLUMN `payment_method` ENUM('cash', 'transfer', 'check', 'bank') NOT NULL DEFAULT 'cash'");

        DB::table('payments')->whereIn('payment_method', ['transfer', 'check'])->update(['payment_method' => 'bank']);

        // Narrow to the final set.
        DB::statement("ALTER TABLE `payments` MODIFY COLUMN `payment_method` ENUM('cash', 'bank') NOT NULL DEFAULT 'cash'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `payments` MODIFY COLUMN `payment_method` ENUM('cash', 'transfer', 'check', 'bank') NOT NULL DEFAULT 'cash'");

        DB::table('payments')->where('payment_method', 'bank')->update(['payment_method' => 'transfer']);

        DB::statement("ALTER TABLE `payments` MODIFY COLUMN `payment_method` ENUM('cash', 'transfer', 'check') NOT NULL DEFAULT 'cash'");
    }
};
