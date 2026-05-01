<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Producto;
use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Venta;
use App\Models\Pago;
use App\Models\Envio;

class CarritoController extends Controller
{
    // Mostrar carrito actual
    public function index()
    {
        $user = Auth::user();
        $carrito = Pedido::where('persona_idPersona', $user->idPersona)
                        ->where('EstadoPedido', 'activo')
                        ->first();
        
        if (!$carrito) {
            $carrito = Pedido::create([
                'FechaPedido' => now(),
                'EstadoPedido' => 'activo',
                'persona_idPersona' => $user->idPersona,
                'direccion_idDireccion' => 1,
                'TotalPedido' => 0
            ]);
        }
        
        $detalles = DetallePedido::where('idPedido', $carrito->idPedido)
                                 ->with('producto')
                                 ->get();
        
        return view('carrito.index', compact('carrito', 'detalles'));
    }
    
    // Agregar producto al carrito
    public function agregar(Request $request)
    {
        $request->validate([
            'idProducto' => 'required|exists:producto,idProducto',
            'cantidad' => 'required|integer|min:1'
        ]);
        
        $user = Auth::user();
        $producto = Producto::find($request->idProducto);
        
        $pedido = Pedido::firstOrCreate(
            [
                'persona_idPersona' => $user->idPersona,
                'EstadoPedido' => 'activo'
            ],
            [
                'FechaPedido' => now(),
                'EstadoPedido' => 'activo',
                'persona_idPersona' => $user->idPersona,
                'direccion_idDireccion' => 1,
                'TotalPedido' => 0
            ]
        );
        
        $detalle = DetallePedido::where('idPedido', $pedido->idPedido)
                                ->where('idProducto', $producto->idProducto)
                                ->first();
        
        if ($detalle) {
            $detalle->Cantidad += $request->cantidad;
            $detalle->Subtotal = $detalle->Cantidad * $producto->Precio;
            $detalle->save();
        } else {
            DetallePedido::create([
                'idPedido' => $pedido->idPedido,
                'idProducto' => $producto->idProducto,
                'Cantidad' => $request->cantidad,
                'PrecioUnitario' => $producto->Precio,
                'Subtotal' => $request->cantidad * $producto->Precio
            ]);
        }
        
        $total = DetallePedido::where('idPedido', $pedido->idPedido)->sum('Subtotal');
        $pedido->TotalPedido = $total;
        $pedido->save();
        
        return redirect('/carrito')->with('success', 'Producto agregado al carrito');
    }
    
    // Eliminar producto del carrito
    public function eliminar($idDetalle)
    {
        $detalle = DetallePedido::findOrFail($idDetalle);
        $pedido = Pedido::find($detalle->idPedido);
        
        if ($pedido->persona_idPersona != Auth::id()) {
            abort(403);
        }
        
        $detalle->delete();
        
        $total = DetallePedido::where('idPedido', $pedido->idPedido)->sum('Subtotal');
        $pedido->TotalPedido = $total;
        $pedido->save();
        
        return redirect('/carrito')->with('success', 'Producto eliminado del carrito');
    }
    
    // Mostrar formulario de checkout
    public function checkout()
    {
        $user = Auth::user();
        
        $carrito = Pedido::where('persona_idPersona', $user->idPersona)
                        ->where('EstadoPedido', 'activo')
                        ->first();
        
        if (!$carrito || $carrito->TotalPedido == 0) {
            return redirect('/carrito')->with('error', 'Tu carrito está vacío');
        }
        
        $detalles = DetallePedido::where('idPedido', $carrito->idPedido)
                                 ->with('producto')
                                 ->get();
        
        return view('carrito.checkout', compact('carrito', 'detalles'));
    }
    
    // Procesar la compra
    public function procesarCheckout(Request $request)
    {
        $user = Auth::user();
        
        $carrito = Pedido::where('persona_idPersona', $user->idPersona)
                        ->where('EstadoPedido', 'activo')
                        ->first();
        
        if (!$carrito || $carrito->TotalPedido == 0) {
            return redirect('/carrito')->with('error', 'Tu carrito está vacío');
        }
        
        // 1. Cambiar estado del pedido a 'confirmado'
        $carrito->EstadoPedido = 'confirmado';
        $carrito->save();
        
        // 2. Crear registro en venta
        $venta = Venta::create([
            'FechaConfirmacion' => now(),
            'TotalVenta' => $carrito->TotalPedido,
            'EstadoVenta' => 'confirmada',
            'persona_rol_idPersonaRol' => 6,
            'pedido_idPedido' => $carrito->idPedido
        ]);
        
        // 3. Crear registro en pago
        Pago::create([
            'EstadoPago' => 'aprobado',
            'FechaCreacion' => now(),
            'MontoTotal' => $carrito->TotalPedido,
            'tipo_pago_idTipo_Pago' => $request->metodo_pago,
            'pedido_idPedido' => $carrito->idPedido,
            'Intento' => 1
        ]);
        
        // 4. Crear registro en envio
        Envio::create([
            'idVenta' => $venta->idVenta,
            'FechaEntregaEstimada' => now()->addDays(5),
            'EstadoEnvio' => 'pendiente',
            'MetodologiaEnvio' => 'correo'
        ]);
        
        // 5. Reducir stock de productos
        $detalles = DetallePedido::where('idPedido', $carrito->idPedido)->get();
        foreach ($detalles as $detalle) {
            $producto = Producto::find($detalle->idProducto);
            $producto->Stock -= $detalle->Cantidad;
            $producto->save();
        }
        
        // 6. Crear un nuevo pedido vacío para futuras compras
        Pedido::create([
            'FechaPedido' => now(),
            'EstadoPedido' => 'activo',
            'persona_idPersona' => $user->idPersona,
            'direccion_idDireccion' => 1,
            'TotalPedido' => 0
        ]);
        
        return redirect('/productos')->with('success', '¡Compra realizada con éxito! Revisa tu email');
    }
}