<!DOCTYPE html>
<html>
<head>
    <title>Mi Carrito - Ecommerce</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .btn { display: inline-block; margin: 10px 0; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border: none; cursor: pointer; }
        .btn-danger { background: #f44336; }
        .total { font-size: 20px; font-weight: bold; text-align: right; }
    </style>
</head>
@auth
<div style="background: #333; color: white; padding: 10px; margin-bottom: 20px; display: flex; justify-content: space-between;">
    <div>
        👤 <strong>{{ Auth::user()->Nombre }}</strong> ({{ Auth::user()->roles->first()->NombreRol ?? 'Sin rol' }})
    </div>
    <div>
        <a href="/productos" style="color: white; margin-right: 15px;">🏠 Productos</a>
        <form method="POST" action="/logout" style="display: inline;">
            @csrf
            <button type="submit" style="background: #f44336; color: white; border: none; padding: 5px 10px; cursor: pointer;">Cerrar Sesión</button>
        </form>
    </div>
</div>
@endauth
<body>
    <h1>Mi Carrito de Compras</h1>
    
    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif
    
    @if($detalles->count() > 0)
        <table>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Acción</th>
            </tr>
            @foreach($detalles as $detalle)
            <tr>
                <td>{{ $detalle->producto->NombreProducto }}</td>
                <td>${{ number_format($detalle->PrecioUnitario, 0, ',', '.') }}</td>
                <td>{{ $detalle->Cantidad }}</td>
                <td>${{ number_format($detalle->Subtotal, 0, ',', '.') }}</td>
                <td>
                    <form method="POST" action="/carrito/eliminar/{{ $detalle->idDetalle_Pedido }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: #f44336; color: white; border: none; padding: 5px 10px; cursor: pointer;">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
        
        <div class="total">
            Total: ${{ number_format($carrito->TotalPedido, 0, ',', '.') }}
        </div>
        
        <a href="/productos" class="btn">Seguir comprando</a>
        <a href="/checkout" class="btn">Finalizar compra</a>
        
    @else
        <p>Tu carrito está vacío.</p>
        <a href="/productos" class="btn">Ver productos</a>
    @endif
    
    <br><br>
    <form method="POST" action="/logout" style="display: inline;">
        @csrf
        <button type="submit" class="btn" style="background:#f44336">Cerrar Sesión</button>
    </form>
</body>

</html>