<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CustomerType;
use App\Models\Tax;

class CustomerTypeTaxSeeder extends Seeder
{
    public function run(): void
    {
        // Customer types
        $types = [
            ['name' => 'Retail', 'discount_pct' => 0, 'default_credit_limit' => 0],
            ['name' => 'Wholesale', 'discount_pct' => 5, 'default_credit_limit' => 5000],
            ['name' => 'Contractor', 'discount_pct' => 10, 'default_credit_limit' => 10000],
        ];
        foreach ($types as $t) {
            CustomerType::firstOrCreate(['name' => $t['name']], $t);
        }

        // Tax
        Tax::firstOrCreate(['name' => 'VAT'], [
            'rate' => 10.00,
            'is_active' => true,
        ]);

        $this->command->info('✓ Customer types + Tax seeded!');
    }
}