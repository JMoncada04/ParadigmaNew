<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrrollment;
use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EnrrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = Student::all();
        $courses = Course::all();

        if ($students->isEmpty() || $courses->isEmpty()) {
            $this->command->error('Necesitas estudiantes y cursos antes de sembrar matrículas.');
            return;
        }

        for ($i = 0; $i < 30; $i++) {
            Enrrollment::factory()->create([
                'student_id' => $students->random()->id,
                'course_id' => $courses->random()->id,
            ]);
        }
    }
}
