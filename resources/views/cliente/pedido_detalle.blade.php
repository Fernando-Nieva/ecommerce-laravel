@extends('layouts.app')

@section('title', 'Detalle Pedido #' . $pedido->idPedido)

@section('content')
<h1>Detalle del Pedido #{{ $pedido->idPedido }}</h1>

<p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($pedido->FechaPedido)->format('d/m/Y H:i') }}</p>
<p><strong>Estado:</strong> {{ $pedido->EstadoPedido }}</p>
<p><strong>Total:</strong> ${{ number_format($pedido->TotalPedido, 0, ',', '.') }}</p>

<h3>Productos</h3>
<table style="width:100%; border-collapse: collapse;">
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

<a href="/mis-pedidos">← Volver a mis pedidos</a>
@endsection