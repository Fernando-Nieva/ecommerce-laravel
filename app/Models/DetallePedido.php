<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePedido extends Model
{
    protected $table = 'detalle_pedido';
    protected $primaryKey = 'idDetalle_Pedido';
    public $timestamps = false;
    
    protected $fillable = [
        'idPedido',
        'idProducto',
        'Cantidad',
        'PrecioUnitario',
        'Subtotal'
    ];
    
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'idProducto', 'idProducto');
    }
    
    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'idPedido', 'idPedido');
    }
}