<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Festival;

class FestivalSeeder extends Seeder
{
     public function run(): void
    {
        Festival::create(['naziv' => 'Exit']);          
        Festival::create(['naziv' => 'Gucha']); 
        Festival::create(['naziv' => 'Nisville']); 
        Festival::create(['naziv' => 'Arsenal Fest']); 
    }
}
