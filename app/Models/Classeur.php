<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classeur extends Model
{
    use HasFactory;
    protected $primaryKey = 'code_classeur';
    protected $table = 't_classeurs';
    public $timestamps = false;
    protected $fillable = [
        'code_classeur',
        'libelle_classeur',
        'note_classeur',
        'couleur_classeur',
        'id_projet',
        'date_insertion',
    ];
}
