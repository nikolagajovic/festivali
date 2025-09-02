<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Muzicar extends Model
{
    use HasFactory;

    protected $table = 'muzicari';
    protected $primaryKey = 'idMuzicara';
    public $timestamps = false;

    protected $fillable = ['ime', 'prezime', 'idTipaInstrumenta'];

    public function instrument() {
        return $this->belongsTo(TipInstrumenta::class, 'idTipaInstrumenta', 'idTipa');
    }

    public function bendovi(){
        return $this->belongsToMany(Bend::class, 'sastav_benda', 'idMuzicara','idBenda')->withPivot('datum1', 'datum2');
    }
}

