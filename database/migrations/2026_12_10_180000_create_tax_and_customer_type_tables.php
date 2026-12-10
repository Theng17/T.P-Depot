<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tax')) {
            Schema::create('tax', function (Blueprint $table) {
                $table->id();
                $table->string('name', 50);
                $table->decimal('rate', 5, 2)->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('customer_type')) {
            Schema::create('customer_type', function (Blueprint $table) {
                $table->id();
                $table->string('name', 50);
                $table->decimal('discount_pct', 5, 2)->default(0);
                $table->decimal('default_credit_limit', 10, 2)->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tax');
        Schema::dropIfExists('customer_type');
    }
};
