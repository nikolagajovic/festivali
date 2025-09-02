<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TipInstrumenta;

class TipInstrumentaSeeder extends Seeder
{
       public function run(): void
    {
        TipInstrumenta::create(['naziv' => 'Gitara']);    
        TipInstrumenta::create(['naziv' => 'Bas gitara']);  
        TipInstrumenta::create(['naziv' => 'Bubnjevi']);   
        TipInstrumenta::create(['naziv' => 'Klavijature']); 
        TipInstrumenta::create(['naziv' => 'Vokal']);     
    }
}
