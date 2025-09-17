<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TrainingCenterSeeder::class,
            AreaSeeder::class,
            CursosSeeder::class,       
            TeachersSeeder::class,
            CourseTeacherSeeder::class,
            ApprenticesSeeder::class,
            ComputersSeeder::class,
        ]);
    }
}
