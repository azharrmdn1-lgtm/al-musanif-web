<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FridayImamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\FridayImam::create([
            'imam_name' => 'Sheikh Abdul Rahman',
            'date' => '2025-11-07',
            'topic' => 'The Importance of Salah',
        ]);

        \App\Models\FridayImam::create([
            'imam_name' => 'Sheikh Yusuf Estes',
            'date' => '2025-11-14',
            'topic' => 'The Life of the Prophet',
        ]);

        \App\Models\FridayImam::create([
            'imam_name' => 'Sheikh Nouman Ali Khan',
            'date' => '2025-11-21',
            'topic' => 'The Miracles of the Quran',
        ]);
    }
}
