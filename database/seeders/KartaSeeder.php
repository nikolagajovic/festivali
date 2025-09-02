<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Karta;

class KartaSeeder extends Seeder
{
    public function run(): void
    {
     
        Karta::create(['idFestivala' => 1, 'godina' => 2023, 'dan' => 1, 'idPosetioca' => 1, 'cena' => 3000]);
        Karta::create(['idFestivala' => 1, 'godina' => 2023, 'dan' => 2, 'idPosetioca' => 1, 'cena' => 3500]);
        Karta::create(['idFestivala' => 3, 'godina' => 2024, 'dan' => 1, 'idPosetioca' => 1, 'cena' => 2000]);

  
        Karta::create(['idFestivala' => 1, 'godina' => 2023, 'dan' => 1, 'idPosetioca' => 2, 'cena' => 3000]);
        Karta::create(['idFestivala' => 4, 'godina' => 2024, 'dan' => 2, 'idPosetioca' => 2, 'cena' => 2500]);

    
        Karta::create(['idFestivala' => 2, 'godina' => 2024, 'dan' => 3, 'idPosetioca' => 3, 'cena' => 1500]);
    }
}
