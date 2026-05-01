<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonaRol extends Model
{
    protected $table = 'persona_rol';
    protected $primaryKey = 'idPersonaRol';
    public $timestamps = false;
    
    protected $fillable = [
        'Estado',
        'persona_idPersona',
        'rol_idRol'
    ];
}