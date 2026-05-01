<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $table = 'persona';
    protected $primaryKey = 'idPersona';
    public $timestamps = false;
    
    protected $fillable = [
        'idTipoPersona',
        'Nombre',
        'Apellido',
        'DNI',
        'CUIT',
        'Email',
        'Telefono',
        'condicion_fiscal_id_condicion_fiscal',
        'RazonSocial',
        'Estado',
        'password',
        'username',
        'remember_token'
    ];
    
    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'persona_rol', 'persona_idPersona', 'rol_idRol');
    }
    
    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'persona_idPersona', 'idPersona');
    }
}