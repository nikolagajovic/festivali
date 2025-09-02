<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Festival extends Model
{
     use HasFactory;

    protected $table = 'festivali';
    protected $primaryKey = 'idFestivala';
    public $timestamps = false;

    protected $fillable = ['naziv'];

    public function bendovi()
    {
        return $this->belongsToMany(Bend::class, 'lineup_festivala', 'idFestivala', 'idBenda')
                    ->withPivot('godina', 'dan');
    }

    public function karte()
    {
        return $this->hasMany(Karta::class, 'idFestivala', 'idFestivala');
    }
}
