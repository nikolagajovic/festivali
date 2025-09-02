<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Bend;

class BendSeeder extends Seeder
{
   
     public function run(): void
    {
        Bend::create(['naziv' => 'Riblja Čorba']);    
        Bend::create(['naziv' => 'EKV']);            
        Bend::create(['naziv' => 'Azra']);            
        Bend::create(['naziv' => 'Bijelo Dugme']);   
    }
}
