<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('debt_id')->constrained('debts')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('reference_no', 50)->unique();
            $table->decimal('amount', 10, 2);
            $table->enum('direction', ['in', 'out']); // in = receive, out = pay
            $table->enum('payment_method', ['cash', 'transfer', 'check'])->default('cash');
            $table->dateTime('payment_date');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index('payment_date');
            $table->index('debt_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};