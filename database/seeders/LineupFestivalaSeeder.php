<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class LineupFestivalaSeeder extends Seeder
{
      public function run(): void
    {
        DB::table('lineup_festivala')->insert([
          
            ['idFestivala' => 1, 'godina' => 2023, 'dan' => 1, 'idBenda' => 1],
            ['idFestivala' => 1, 'godina' => 2023, 'dan' => 2, 'idBenda' => 2],
            ['idFestivala' => 1, 'godina' => 2023, 'dan' => 3, 'idBenda' => 3],
         
            ['idFestivala' => 1, 'godina' => 2024, 'dan' => 1, 'idBenda' => 4],
            ['idFestivala' => 3, 'godina' => 2024, 'dan' => 1, 'idBenda' => 2],
            ['idFestivala' => 4, 'godina' => 2024, 'dan' => 2, 'idBenda' => 1],
            ['idFestivala' => 2, 'godina' => 2024, 'dan' => 3, 'idBenda' => 3],
        ]);
    }
}
