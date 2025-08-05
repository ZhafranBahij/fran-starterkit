<?php

namespace Database\Seeders;

use App\Models\MasterLetter;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterLetterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MasterLetter::factory()
            ->count(36)
            ->create([
                'created_at' => now(),
            ]);
    }
}
