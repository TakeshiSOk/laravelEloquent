<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class CursosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('courses')->insert([
    ['name' => 'Contabilidad Básica', 'training_center_id' => 1, 'area_id' => 1],
    ['name' => 'Automatización de Procesos', 'training_center_id' => 2, 'area_id' => 2],
    ['name' => 'Programación Web', 'training_center_id' => 3, 'area_id' => 3],
]);

    }
}
