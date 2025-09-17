<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class ApprenticesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('apprentices')->insert([
    ['name' => 'Juan Torres', 'course_id' => 1],
    ['name' => 'María Rodríguez', 'course_id' => 2],
    ['name' => 'Pedro Sánchez', 'course_id' => 3],
]);

    }
}
