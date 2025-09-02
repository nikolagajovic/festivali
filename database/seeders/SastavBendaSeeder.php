<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class SastavBendaSeeder extends Seeder
{
     public function run(): void
    {
     
        DB::table('sastav_benda')->insert([
            ['idMuzicara' => 1, 'idBenda' => 1, 'datum1' => '1978-08-15', 'datum2' => null], 
            ['idMuzicara' => 2, 'idBenda' => 2, 'datum1' => '1982-01-01', 'datum2' => '1994-11-05'],
            ['idMuzicara' => 3, 'idBenda' => 2, 'datum1' => '1982-01-01', 'datum2' => '1994-11-05'], 
            ['idMuzicara' => 4, 'idBenda' => 3, 'datum1' => '1977-01-01', 'datum2' => '1984-01-01'], 
            ['idMuzicara' => 5, 'idBenda' => 4, 'datum1' => '1974-01-01', 'datum2' => '1989-01-01'], 
        ]);
    }
}
