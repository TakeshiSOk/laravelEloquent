<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class TeachersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('teachers')->insert([
    ['name' => 'Carlos Pérez'],
    ['name' => 'Laura Gómez'],
    ['name' => 'Andrés Martínez'],
]);

    }
}
