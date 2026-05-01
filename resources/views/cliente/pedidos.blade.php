<!DOCTYPE html>
<html>
<head>
    <title>Mis Pedidos - Ecommerce</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .btn { display: inline-block; padding: 5px 10px; background: #4CAF50; color: white; text-decoration: none; }
    </style>
</head>
<body>

@auth
<div style="background: #333; color: white; padding: 10px; margin-bottom: 20px; display: flex; justify-content: space-between;">
    <div>👤 <strong>{{ Auth::user()->Nombre }}</strong> ({{ Auth::user()->roles->first()->NombreRol ?? 'Sin rol' }})</div>
    <div>
        <a href="/productos" style="color: white; margin-right: 15px;">🏠 Productos</a>
        <a href="/carrito" style="color: white; margin-right: 15px;">🛒 Carrito</a>
        <form method="POST" action="/logout" style="display: inline;">
            @csrf
            <button type="submit" style="background: #f44336; color: white; border: none; padding: 5px 10px; cursor: pointer;">Cerrar Sesión</button>
        </form>
    </div>
</div>
@endauth

<h1>Mis Pedidos</h1>

@if($pedidos->count() > 0)
    <table>
        <tr>
            <th>ID Pedido</th>
            <th>Fecha compra</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
        @foreach($pedidos as $pedido)
        <tr>
            <td>#{{ $pedido->idPedido }}</td>
            <td>{{ $pedido->venta ? \Carbon\Carbon::parse($pedido->venta->FechaConfirmacion)->format('d/m/Y H:i') : \Carbon\Carbon::parse($pedido->FechaPedido)->format('d/m/Y H:i') }}</td>
            <td>${{ number_format($pedido->TotalPedido, 0, ',', '.') }}</td>
            <td>{{ $pedido->EstadoPedido }}</td>
            <td>
                <a href="/mis-pedidos/{{ $pedido->idPedido }}" class="btn">Ver detalle</a>
            </td>
        </tr>
        @endforeach
    </table>
@else
    <p>No tienes pedidos realizados.</p>
    <a href="/productos" class="btn">Ir a comprar</a>
@endif

<br><br>
<a href="/productos" class="btn">← Volver a productos</a>

</body>
</html>