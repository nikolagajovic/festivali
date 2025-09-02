<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
        
            TipInstrumentaSeeder::class,
            BendSeeder::class,
            FestivalSeeder::class,
            PosetilacSeeder::class,

            MuzicarSeeder::class,
            KartaSeeder::class,

            SastavBendaSeeder::class,
            LineupFestivalaSeeder::class,
        ]);
    }
}
