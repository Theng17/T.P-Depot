<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    private function setRole(array $values, string $default): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            $list = "'".implode("', '", $values)."'";
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM($list) NOT NULL DEFAULT '$default'");

            return;
        }

        // sqlite/pgsql: let the schema builder rebuild the column.
        Schema::table('users', function (Blueprint $table) use ($values, $default) {
            $table->enum('role', $values)->default($default)->change();
        });
    }

    public function up(): void
    {
        // Widen first so existing 'seller' rows stay valid while the data is migrated.
        $this->setRole(['admin', 'stock_keeper', 'seller', 'cashier'], 'cashier');

        DB::table('users')->where('role', 'seller')->update(['role' => 'cashier']);

        // Narrow to the final set — no more 'seller'.
        $this->setRole(['admin', 'cashier', 'stock_keeper'], 'cashier');
    }

    public function down(): void
    {
        $this->setRole(['admin', 'stock_keeper', 'seller', 'cashier'], 'seller');

        DB::table('users')->where('role', 'cashier')->update(['role' => 'seller']);

        $this->setRole(['admin', 'stock_keeper', 'seller'], 'seller');
    }
};
