<?php

namespace Database\Factories;

use App\Models\Enrrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Grade>
 */
class GradeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->randomElement([
                'Primer Parcial',
                'Segundo Parcial',
                'Examen Final',
                'Proyecto de Clase',
                'Tarea de Investigación'
            ]),
            'description' => $this->faker->optional()->sentence(),
            'score' => $this->faker->randomFloat(2, 0, 100), // Nota de 0 a 100
            'weight' => $this->faker->randomElement([10, 20, 30, 40]), // Peso porcentual
            'evaluation_date' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'enrollment_id' => Enrrollment::factory(),
        ];
    }
}
