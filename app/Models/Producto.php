<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'producto';
    protected $primaryKey = 'idProducto';
    public $timestamps = false;
    
    protected $fillable = [
        'idCategoria',
        'NombreProducto',
        'Descripcion',
        'Precio',
        'Stock',
        'persona_rol_idPersonaRol'
    ];
    
    public function detallePedido()
    {
        return $this->hasMany(DetallePedido::class, 'idProducto', 'idProducto');
    }
    
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'idCategoria', 'idCategoria');
    }
}