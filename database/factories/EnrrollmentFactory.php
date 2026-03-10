<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Enrrollment>
 */
class EnrrollmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = $this->faker->randomElement(['inscrito', 'retirado', 'finalizado']);

        return [
            'enrollment_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'status' => $status,
            'final_average' => $status === 'finalizado'
                ? $this->faker->randomFloat(2, 60, 100)
                : null,
            'student_id' => Student::factory(),
            'course_id' => Course::factory(),
        ];
    }
}
