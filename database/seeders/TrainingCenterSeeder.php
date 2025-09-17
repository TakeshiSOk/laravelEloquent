<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrainingCenterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('training_centers')->insert([
            ['name' => 'Centro de Comercio y Servicios'],
            ['name' => 'Centro de Electricidad y Automatización'],
            ['name' => 'Centro de Software y Tecnología'],
        ]);


    }
}
