<!DOCTYPE html>
<html>
<head>
    <title>Detalle Pedido #{{ $pedido->idPedido }} - Ecommerce</title>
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

<h1>Detalle del Pedido #{{ $pedido->idPedido }}</h1>

<p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($pedido->FechaPedido)->format('d/m/Y H:i') }}</p>
<p><strong>Estado:</strong> {{ $pedido->EstadoPedido }}</p>
<p><strong>Total:</strong> ${{ number_format($pedido->TotalPedido, 0, ',', '.') }}</p>

<h3>Productos</h3>
<table>
    <thead>
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio unitario</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($detalles as $detalle)
        <tr>
            <td>{{ $detalle->producto->NombreProducto }}</td>
            <td>{{ $detalle->Cantidad }}</td>
            <td>${{ number_format($detalle->PrecioUnitario, 0, ',', '.') }}</td>
            <td>${{ number_format($detalle->Subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>
<a href="/mis-pedidos" class="btn">← Volver a mis pedidos</a>
<a href="/productos" class="btn">Seguir comprando</a>

</body>
</html>