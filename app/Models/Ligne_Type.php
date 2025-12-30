<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ligne_Type extends Model
{
     use HasFactory;
    protected $table = 't_feuille_ligne_types';
    public $timestamps = false;
    protected $primaryKey = 'code_feuille_ligne_type';
    protected $fillable = [
        'code_feuille_ligne_type',
        'valeur_feuille_ligne_type',
        'structure_feuille_ligne_type',
        'date_insertion'
    ];
}
