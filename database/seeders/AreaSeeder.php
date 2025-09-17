<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class AreaSeeder extends Seeder

{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('areas')->insert([
            ['name' => 'Gestión Empresarial', 'training_center_id' => 1],
            ['name' => 'Electricidad Industrial', 'training_center_id' => 2],
            ['name' => 'Desarrollo de Software', 'training_center_id' => 3],
        ]);

    }
}
