<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Activity::create([
            'title' => 'Community BBQ',
            'date' => '2025-12-01',
            'description' => 'A fun BBQ for the whole community.',
            'location' => 'Masjid Al-Musanif',
        ]);

        \App\Models\Activity::create([
            'title' => 'Quran Competition',
            'date' => '2025-12-15',
            'description' => 'A Quran recitation competition for all ages.',
            'location' => 'Masjid Al-Musanif',
        ]);
    }
}
