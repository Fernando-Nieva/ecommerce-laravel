<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Envio extends Model
{
    protected $table = 'envio';
    protected $primaryKey = 'idEnvio';
    public $timestamps = false;
    
    protected $fillable = [
        'idVenta',
        'FechaEnvio',
        'FechaEntregaEstimada',
        'FechaEntregaReal',
        'EstadoEnvio',
        'MetodologiaEnvio'
    ];
}