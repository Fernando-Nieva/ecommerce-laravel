<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $table = 'pago';
    protected $primaryKey = 'idPago';
    public $timestamps = false;
    
    protected $fillable = [
        'EstadoPago',
        'FechaCreacion',
        'FechaPago',
        'MontoTotal',
        'tipo_pago_idTipo_Pago',
        'ReferenciaPago',
        'pedido_idPedido',
        'Intento'
    ];
}