<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('admin_code', 50)->unique();
            $table->enum('access_level', ['super', 'normal'])->default('normal');
            $table->string('department', 100)->nullable();
            $table->boolean('can_write_off')->default(false);
            $table->boolean('can_set_credit')->default(true);
            $table->date('hired_date')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};