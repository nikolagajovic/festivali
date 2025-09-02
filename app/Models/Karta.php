<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karta extends Model
{
    use HasFactory;

    protected $table = 'karte';
    public $timestamps = false;

   
    protected $primaryKey = null;

    
    public $incrementing = false;

    protected $fillable = [
        'idFestivala',
        'idPosetioca',
        'godina',
        'dan',
        'cena',
    ];

    public function festival()
    {
        return $this->belongsTo(Festival::class, 'idFestivala', 'idFestivala');
    }

    public function posetilac()
    {
        return $this->belongsTo(Posetilac::class, 'idPosetioca', 'idPosetioca');
    }
}
