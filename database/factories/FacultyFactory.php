<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Faculty>
 */
class FacultyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'employee_code' =>$this->faker->unique()->numberBetween(1000,9999),

            'specialty' => $this->faker->randomElement([
                'Mathematics',
                'Physics',
                'Programming',
                'Databases',
                'Networks',
                'Artificial Intelligence',
                'Software Engineering'
            ]),

            'hire_date' => $this->faker->date(),

            'status' => $this->faker->randomElement(['active','inactive']),
        ];
    }
}
