<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\HasBuilder;
use Illuminate\Database\Eloquent\Model;

class Bend extends Model
{
    use HasFactory;

    protected $table = 'bendovi';
    protected $primaryKey = 'idBenda';
    public $timestamps = false;

     protected $fillable = ['naziv'];

      public function muzicari()
    {
        return $this->belongsToMany(Muzicar::class, 'sastav_benda', 'idBenda', 'idMuzicara')
                    ->withPivot('datum1', 'datum2');
    }

    public function festivali()
    {
        return $this->belongsToMany(Festival::class, 'lineup_festivala', 'idBenda', 'idFestivala')
                    ->withPivot('godina', 'dan');
    }
}
