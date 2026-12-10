<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('debts', function (Blueprint $table) {
            $table->id();
            $table->string('debt_code', 50)->unique();

            // Polymorphic: customer or supplier
            $table->string('debtor_type', 50);
            $table->unsignedBigInteger('debtor_id');

            // Source references (one of these will be filled)
            $table->foreignId('sale_id')->nullable()->constrained('sales')->restrictOnDelete();
            $table->foreignId('purchase_id')->nullable()->constrained('purchases')->restrictOnDelete();

            // Direction
            $table->enum('direction', ['receivable', 'payable']);

            // Amounts
            $table->decimal('original_amount', 10, 2);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('remaining_amount', 10, 2);

            // Aging
            $table->date('due_date');
            $table->integer('aging_days')->default(0);
            $table->enum('aging_bucket', ['current', '0-30', '31-60', '61-90', '90+'])->default('current');

            // Status
            $table->enum('status', ['active', 'partial', 'paid', 'overdue', 'written_off'])->default('active');

            $table->text('note')->nullable();
            $table->timestamps();

            // Indexes for debt reports
            $table->index(['debtor_type', 'debtor_id']);
            $table->index('status');
            $table->index('aging_bucket');
            $table->index('direction');
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('debts');
    }
};