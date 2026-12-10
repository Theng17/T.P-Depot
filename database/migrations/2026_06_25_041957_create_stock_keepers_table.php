<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_keepers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('keeper_code', 50)->unique();
            $table->string('warehouse_zone', 100)->nullable();
            $table->enum('shift', ['morning', 'evening', 'full'])->default('full');
            $table->boolean('can_approve_purchase')->default(false);
            $table->decimal('max_purchase_amount', 10, 2)->default(0);
            $table->date('hired_date')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_keepers');
    }
};