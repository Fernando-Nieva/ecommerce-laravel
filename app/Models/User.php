<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Usar tu tabla 'persona'
    protected $table = 'persona';
    
    // La clave primaria es 'idPersona'
    protected $primaryKey = 'idPersona';
    
    // Laravel espera 'id' por defecto, se lo indicamos
    public function getAuthIdentifierName()
    {
        return 'idPersona';
    }
    
    // Desactivar timestamps (tu tabla no tiene created_at/updated_at)
    public $timestamps = false;
    
    // Campos que se pueden llenar masivamente
    protected $fillable = [
        'Nombre',
        'Apellido',
        'Email',
        'username',
        'password',
        'Telefono',
        'idTipoPersona',
        'condicion_fiscal_id_condicion_fiscal',
        'Estado'
    ];
    
    // Ocultar campos sensibles
    protected $hidden = [
        'password',
        'remember_token',
    ];
    
    // Campos que se deben convertir a tipos nativos
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function roles()
{
    return $this->belongsToMany(Rol::class, 'persona_rol', 'persona_idPersona', 'rol_idRol');
}
    // Decirle a Laravel que use 'Email' para login (opcional, también puede ser 'username')
    public function getAuthPassword()
    {
        return $this->password;
    }
}