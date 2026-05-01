<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'venta';
    protected $primaryKey = 'idVenta';
    public $timestamps = false;
    
    protected $fillable = [
        'FechaConfirmacion',
        'TotalVenta',
        'EstadoVenta',
        'persona_rol_idPersonaRol',
        'pedido_idPedido'
    ];
    
    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_idPedido', 'idPedido');
    }
}