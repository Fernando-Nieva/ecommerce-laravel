@extends('layouts.app')

@section('title', 'Mis Pedidos')

@section('content')
<h1>Mis Pedidos</h1>

@if($pedidos->count() > 0)
    <table style="width:100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>ID Pedido</th>
                <th>Fecha compra</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pedidos as $pedido)
            <tr>
                <td>#{{ $pedido->idPedido }}</td>
                <td>{{ $pedido->venta ? \Carbon\Carbon::parse($pedido->venta->FechaConfirmacion)->format('d/m/Y H:i') : \Carbon\Carbon::parse($pedido->FechaPedido)->format('d/m/Y H:i') }}</td>
                <td>${{ number_format($pedido->TotalPedido, 0, ',', '.') }}</td>
                <td>{{ $pedido->EstadoPedido }}</td>
                <td>
                    <a href="/mis-pedidos/{{ $pedido->idPedido }}" style="background:#4CAF50; color:white; padding:5px 10px; text-decoration:none;">Ver detalle</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No tienes pedidos realizados.</p>
    <a href="/productos" class="btn" style="display:inline-block; background:#4CAF50; color:white; padding:10px; text-decoration:none;">Ir a comprar</a>
@endif
@endsection