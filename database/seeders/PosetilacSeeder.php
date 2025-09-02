<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Posetilac;

class PosetilacSeeder extends Seeder
{
      public function run(): void
    {
        Posetilac::create(['ime' => 'Petar Petrović']); 
        Posetilac::create(['ime' => 'Ana Anić']);       
        Posetilac::create(['ime' => 'Jovan Jovanović']);
    }
}
