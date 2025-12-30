<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Feuille_Etrangere extends Model
{
    protected $table = 't_feuille_etrangere';
    public $timestamps = false;
    use HasFactory;
    protected $fillable = [
        'nom_table',
        'nom_colonne',
        'valeur',
        'date_insertion'
    ];
}
