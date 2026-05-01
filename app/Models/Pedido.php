<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Persona;

class Pedido extends Model
{
    protected $table = 'pedido';
    protected $primaryKey = 'idPedido';
    public $timestamps = false;
    
    protected $fillable = [
        'FechaPedido',
        'EstadoPedido',
        'persona_idPersona',
        'direccion_idDireccion',
        'TotalPedido'
    ];
    
    public function venta()
    {
        return $this->hasOne(Venta::class, 'pedido_idPedido', 'idPedido');
    }
    
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'persona_idPersona', 'idPersona');
    }
}