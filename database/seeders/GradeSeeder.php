<?php

namespace Database\Seeders;

use App\Models\Enrrollment;
use App\Models\Grade;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $enrollments = Enrrollment::all();

        if ($enrollments->isEmpty()) {
            $this->command->warn('No hay matrículas registradas. Crea matrículas primero.');
            return;
        }

        foreach ($enrollments as $enrollment) {
            Grade::factory()->createMany([
                [
                    'title' => 'Parcial 1',
                    'weight' => 30.00,
                    'enrollment_id' => $enrollment->id,
                ],
                [
                    'title' => 'Parcial 2',
                    'weight' => 30.00,
                    'enrollment_id' => $enrollment->id,
                ],
                [
                    'title' => 'Examen Final',
                    'weight' => 40.00,
                    'enrollment_id' => $enrollment->id,
                ],
            ]);
        }
    }
}
