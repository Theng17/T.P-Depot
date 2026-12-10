<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function setMethod(array $values, string $default): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            $list = "'".implode("', '", $values)."'";
            DB::statement("ALTER TABLE `payments` MODIFY COLUMN `payment_method` ENUM($list) NOT NULL DEFAULT '$default'");

            return;
        }

        // sqlite/pgsql: let the schema builder rebuild the column.
        Schema::table('payments', function (Blueprint $table) use ($values, $default) {
            $table->enum('payment_method', $values)->default($default)->change();
        });
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Widen first so any existing 'transfer'/'check' rows stay valid while we migrate the data.
        $this->setMethod(['cash', 'transfer', 'check', 'bank'], 'cash');

        DB::table('payments')->whereIn('payment_method', ['transfer', 'check'])->update(['payment_method' => 'bank']);

        // Narrow to the final set.
        $this->setMethod(['cash', 'bank'], 'cash');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->setMethod(['cash', 'transfer', 'check', 'bank'], 'cash');

        DB::table('payments')->where('payment_method', 'bank')->update(['payment_method' => 'transfer']);

        $this->setMethod(['cash', 'transfer', 'check'], 'cash');
    }
};
