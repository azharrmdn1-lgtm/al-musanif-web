<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FinanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Finance::create([
            'type' => 'income',
            'amount' => 1000.00,
            'description' => 'Donation from community member',
            'date' => '2025-11-01',
        ]);

        \App\Models\Finance::create([
            'type' => 'expense',
            'amount' => 200.00,
            'description' => 'Electricity bill',
            'date' => '2025-11-05',
        ]);
    }
}
