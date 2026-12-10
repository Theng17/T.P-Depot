<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cashiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('cashier_code', 50)->unique();
            $table->string('pos_terminal', 50)->nullable();
            $table->enum('shift', ['morning', 'evening', 'full'])->default('full');
            $table->decimal('commission_rate', 5, 2)->default(0);
            $table->decimal('daily_sale_target', 10, 2)->default(0);
            $table->boolean('can_discount')->default(false);
            $table->decimal('max_discount_pct', 5, 2)->default(0);
            $table->date('hired_date')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cashiers');
    }
};