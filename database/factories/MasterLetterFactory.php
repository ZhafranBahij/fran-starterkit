<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MasterLetter>
 */
class MasterLetterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'letter_number' => strtoupper(Str::random(10)),
            'type' => fake()->randomElement(['incoming', 'outgoing']),
            'subject' => fake()->sentence(),
            'origin' => fake()->company(),
            'received_date' => fake()->date(),
            'letter_date' => fake()->date(),
            'status' => fake()->randomElement(['baru', 'didisposisi', 'selesai']),
            'created_by_id' => \App\Models\User::inRandomOrder()->first()->id,
            'updated_by_id' => \App\Models\User::inRandomOrder()->first()->id,
        ];
    }
}
