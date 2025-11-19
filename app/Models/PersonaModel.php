<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonaModel extends Model
{
    protected $table = 'persona';
    protected $primaryKey = 'idPersona';
    public $timestamps = true;
    protected $fillable = [
        'nombre',
        'paterno',
        'materno',
        'ci',
    ];
}