<?php

namespace Database\Seeders;

use App\Models\IncomingLetter;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IncomingLetterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        IncomingLetter::factory()
            ->count(10)
            ->create([
                'created_at' => now(),
            ]);
    }
}
