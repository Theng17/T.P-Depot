<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'created_by')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('created_by')->nullable()->after('role');
            });
        }

        if (! Schema::hasColumn('customers', 'customer_type_id')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->unsignedBigInteger('customer_type_id')->nullable()->after('id');
            });
        }

        if (! Schema::hasColumn('sales', 'tax_id')) {
            Schema::table('sales', function (Blueprint $table) {
                $table->unsignedBigInteger('tax_id')->nullable()->after('cashier_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'created_by')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('created_by');
            });
        }
    }
};
