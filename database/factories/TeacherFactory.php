<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_code' => 'EMP-' . $this->faker->unique()->numberBetween(1000, 9999),
            'specialty'     => $this->faker->randomElement(['Matemáticas', 'Historia', 'Ciencias', 'Programación', 'Inglés']),
            'hire_date'     => $this->faker->date('Y-m-d', 'now'),
            'status'        => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
