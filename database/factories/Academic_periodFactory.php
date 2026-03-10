<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\academic_period>
 */
class Academic_periodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('-1 year', '+1 year');
        $endDate = (clone $startDate)->modify('+3 months');

        return [
            'name'       => $this->faker->randomElement(['Primer Pacial', 'Segundo Parcial', 'Tercer Parcial']) . ' ' . $startDate->format('Y'),
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'status'     => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
