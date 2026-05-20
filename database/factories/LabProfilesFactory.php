<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LabProfiles>
 */
class LabProfilesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'courseName' => fake()->streetName,
            'description' => fake()->text,
            'courseImage' => null,
            'virtualEnvironmentID' => random_int(1,10)
        ];
    }
}
