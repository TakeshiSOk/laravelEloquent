<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class ComputersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('computers')->insert([
    ['brand' => 'Dell', 'apprentice_id' => 1],
    ['brand' => 'HP', 'apprentice_id' => 2],
    ['brand' => 'Lenovo', 'apprentice_id' => 3],
]);

    }
}
