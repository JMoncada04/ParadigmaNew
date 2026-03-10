<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Academic_period;

class Academic_periodSeeder extends Seeder
{
    public static function factory(int $int)
    {
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Academic_period::factory()->count(3)->create();
    }
}
