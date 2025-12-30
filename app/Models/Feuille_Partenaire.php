<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Feuille_Partenaire extends Model
{
    protected $table = 't_feuille_partenaire';
    public $timestamps = false;
    use HasFactory;
    protected $fillable = [
        'code_feuille',
        'code_partenaire',
        'date_insertion'
    ];
}
