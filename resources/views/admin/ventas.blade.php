@extends('layouts.app')

@section('title', 'Ventas')

@section('content')
<h1>Historial de Ventas</h1>

<table style="width:100%; border-collapse: collapse;">
    <thead>
        <tr>
            <th>ID Venta</th>
            <th>ID Pedido</th>
            <th>Cliente</th>
            <th>Fecha</th>
            <th>Total</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ventas as $venta)
        <tr>
            <td>{{ $venta->idVenta }}</td>
            <td>{{ $venta->pedido_idPedido }}</td>
            <td>{{ $venta->pedido->persona->Nombre ?? 'N/A' }} {{ $venta->pedido->persona->Apellido ?? '' }}</td>
            <td>{{ \Carbon\Carbon::parse($venta->FechaConfirmacion)->format('d/m/Y H:i') }}</td>
            <td>${{ number_format($venta->TotalVenta, 0, ',', '.') }}</td>
            <td>{{ $venta->EstadoVenta }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="/admin">← Volver al panel</a>
@endsection