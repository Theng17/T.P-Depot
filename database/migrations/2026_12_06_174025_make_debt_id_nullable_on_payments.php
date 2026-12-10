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
    private function setNullable(bool $nullable): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            $null = $nullable ? 'NULL' : 'NOT NULL';
            DB::statement("ALTER TABLE `payments` MODIFY COLUMN `debt_id` BIGINT UNSIGNED $null");

            return;
        }

        // sqlite/pgsql: let the schema builder rebuild the column.
        Schema::table('payments', function (Blueprint $table) use ($nullable) {
            $table->unsignedBigInteger('debt_id')->nullable($nullable)->change();
        });
    }

    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['debt_id']);
        });

        $this->setNullable(true);

        Schema::table('payments', function (Blueprint $table) {
            $table->foreign('debt_id')->references('id')->on('debts')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['debt_id']);
        });

        $this->setNullable(false);

        Schema::table('payments', function (Blueprint $table) {
            $table->foreign('debt_id')->references('id')->on('debts')->restrictOnDelete();
        });
    }
};
