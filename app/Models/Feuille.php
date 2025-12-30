<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feuille extends Model
{
    protected $table = 't_feuilles';
    public $timestamps = false;
    protected $primaryKey = 'code_feuille';
    protected $fillable = [
        'code_feuille',
        'code_classeur',
        'nom_feuille',
        'libelle_feuille',
        'nb_ligne_impr',
        'icone',
        'note',
        'table_feuille',
        'structure_table',
        'structure_view',
        'source_donnees',
        'statut',
        'date_insertion'
    ];
}
