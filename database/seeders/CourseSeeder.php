<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = Teacher::all();
        $periods = Academic_periodSeeder::all();

        if ($teachers->isEmpty() || $periods->isEmpty()) {
            $this->command->warn('No hay profesores o periodos en la base de datos. Creando algunos por defecto...');
            $teachers = Teacher::factory(5)->create();
            $periods = Academic_periodSeeder::factory(2)->create();
        }

        Course::factory(15)->create([
            'teacher_id' => fn() => $teachers->random()->id,
            'academic_period_id' => fn() => $periods->random()->id,
        ]);
    }
}
