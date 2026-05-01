<!DOCTYPE html>
<html>
<head>
    <title>Ventas - Administración</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .btn { display: inline-block; padding: 5px 10px; background: #4CAF50; color: white; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Historial de Ventas</h1>
    
    <table>
        <tr>
            <th>ID Venta</th>
            <th>ID Pedido</th>
            <th>Cliente</th>
            <th>Fecha</th>
            <th>Total</th>
            <th>Estado</th>
        </tr>
        @foreach($ventas as $venta)
        <tr>
            <td>{{ $venta->idVenta }}</td>
            <td>{{ $venta->pedido_idPedido }}</td>
            <td>{{ $venta->pedido->persona->Nombre ?? 'N/A' }} {{ $venta->pedido->persona->Apellido ?? '' }}</td>
            <td>{{ $venta->FechaConfirmacion }}</td>
            <td>${{ number_format($venta->TotalVenta, 0, ',', '.') }}</td>
            <td>{{ $venta->EstadoVenta }}</td>
        </tr>
        @endforeach
    </table>
    
    <br>
    <a href="/admin" class="btn">Volver al panel</a>
</body>
</html>