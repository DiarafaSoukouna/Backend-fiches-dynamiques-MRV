<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feuille_Ligne extends Model
{
     protected $table = 't_feuille_lignes';
    public $timestamps = false;
    protected $primaryKey = 'code_feuille_ligne';
    protected $fillable = [
        'code_feuille_ligne',
        'code_feuille',
        'nom_ligne',
        'libelle_ligne',
        'type_ligne',
        'requis',
        'afficher',
        'nom_colonne',
        'rang',
        'options_ligne',
        'mobile',
        'formulaire',
        'date_insertion'
    ];
}
