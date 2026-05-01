<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    
    // Relación con Venta (una venta pertenece a un pedido)
    public function venta()
    {
        return $this->hasOne(Venta::class, 'pedido_idPedido', 'idPedido');
    }
}