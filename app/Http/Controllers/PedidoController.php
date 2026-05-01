<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pedido;
use App\Models\DetallePedido;

class PedidoController extends Controller
{
    // Mostrar todos los pedidos del cliente
    public function index()
    {
        $user = Auth::user();
        
        // Solo clientes pueden ver sus pedidos
        $rol = $user->roles->first()->NombreRol ?? '';
        if ($rol !== 'Cliente') {
            abort(403, 'Solo los clientes pueden ver sus pedidos');
        }
        
        $pedidos = Pedido::where('persona_idPersona', $user->idPersona)
                        ->where('EstadoPedido', 'confirmado')
                        ->with('venta')
                        ->orderBy('FechaPedido', 'desc')
                        ->get();
        
        return view('cliente.pedidos', compact('pedidos'));
    }
    
    // Ver detalle de un pedido específico
    public function show($id)
    {
        $user = Auth::user();
        
        $pedido = Pedido::where('idPedido', $id)
                        ->where('persona_idPersona', $user->idPersona)
                        ->firstOrFail();
        
        $detalles = DetallePedido::where('idPedido', $pedido->idPedido)
                                 ->with('producto')
                                 ->get();
        
        return view('cliente.pedido_detalle', compact('pedido', 'detalles'));
    }
}