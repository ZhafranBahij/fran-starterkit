<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\IncomingLetter>
 */
class IncomingLetterFactory extends Factory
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
            'subject' => fake()->sentence(),
            'origin' => fake()->company(),
            'received_date' => fake()->date(),
            'letter_date' => fake()->date(),
            'file_path' => 'files/incoming/' . fake()->uuid() . '.pdf',
            'status' => fake()->randomElement(['baru', 'didisposisi', 'selesai']),
            'created_by_id' => \App\Models\User::inRandomOrder()->first()->id,
            'updated_by_id' => \App\Models\User::inRandomOrder()->first()->id,
        ];
    }
}
