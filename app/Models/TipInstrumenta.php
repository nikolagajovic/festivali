<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipInstrumenta extends Model
{
    use HasFactory;

    protected $table = 'tip_instrumenta';
    protected $primaryKey = 'idTipa';
    public $timestamps = false;

    protected $fillable = ['naziv'];

    public function muzicari(){
        return $this->hasMany(Muzicar::class,'idTipinstrumenta','idTipa');
    }
}
