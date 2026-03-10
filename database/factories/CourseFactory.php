<?php

namespace Database\Factories;

use App\Models\Academic_period;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->randomElement([
                'Cálculo Diferencial',
                'Programación Orientada a Objetos',
                'Base de Datos I',
                'Sistemas Operativos',
                'Ingeniería de Software',
                'Redes de Computadoras',
                'Estructura de Datos'
            ]),
            'code' => strtoupper($this->faker->unique()->bothify('??-###')),
            'description' => $this->faker->sentence(15),
            'credits' => $this->faker->numberBetween(1, 5),
            'teacher_id' => Teacher::factory(),
            'academic_period_id' => Academic_period::factory(),
            'capacity' => $this->faker->randomElement([20, 25, 30, 40]),
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
