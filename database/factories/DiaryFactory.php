<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Diary>
 */
class DiaryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'day_description' => $this->faker->paragraph(3),
            'day_status' => $this->faker->boolean(), // Random true/false
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
