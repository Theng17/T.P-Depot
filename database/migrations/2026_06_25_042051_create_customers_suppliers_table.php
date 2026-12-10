<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('phone', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->text('address')->nullable();
            $table->decimal('balance', 10, 2)->default(0); // គេជំពាក់យើង
            $table->decimal('credit_limit', 10, 2)->default(0);
            $table->dateTime('last_payment_date')->nullable();
            $table->decimal('total_purchased', 10, 2)->default(0);
            $table->enum('debt_status', ['good', 'warning', 'overdue', 'blacklist'])->default('good');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index('debt_status');
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('phone', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->text('address')->nullable();
            $table->decimal('balance', 10, 2)->default(0); // យើងជំពាក់គេ
            $table->dateTime('last_payment_date')->nullable();
            $table->decimal('total_purchased', 10, 2)->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('customers');
    }
};