<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Muzicar;

class MuzicarSeeder extends Seeder
{
  public function run(): void
    {
        Muzicar::create(['ime' => 'Bora', 'prezime' => 'Đorđević', 'idTipaInstrumenta' => 5]);  
        Muzicar::create(['ime' => 'Milan', 'prezime' => 'Mladenović', 'idTipaInstrumenta' => 1]); 
        Muzicar::create(['ime' => 'Margita', 'prezime' => 'Stefanović', 'idTipaInstrumenta' => 4]); 
        Muzicar::create(['ime' => 'Johnny', 'prezime' => 'Štulić', 'idTipaInstrumenta' => 1]);  
        Muzicar::create(['ime' => 'Goran', 'prezime' => 'Bregović', 'idTipaInstrumenta' => 1]);  
    }
}
