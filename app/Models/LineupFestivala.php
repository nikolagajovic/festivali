<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LineupFestivala extends Model
{
    use HasFactory;
    
    protected $table = 'lineup_festivala';
    public $timestamps = false;
    
    
    protected $primaryKey = null;
    public $incrementing = false;
    
    protected $fillable = ['idFestivala', 'idBenda', 'godina', 'dan'];
}