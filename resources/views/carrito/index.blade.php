@extends('layouts.app')

@section('title', 'Mi Carrito')

@section('content')
<h1>Mi Carrito de Compras</h1>

@if($detalles->count() > 0)
    <table style="width:100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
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
                        <button type="submit" style="background:#f44336; color:white; border:none; padding:5px 10px;">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="font-size:20px; font-weight:bold; text-align:right; margin:20px 0;">
        Total: ${{ number_format($carrito->TotalPedido, 0, ',', '.') }}
    </div>
    
    <a href="/productos" class="btn" style="display:inline-block; margin-right:10px;">Seguir comprando</a>
    <a href="/checkout" class="btn" style="display:inline-block; background:#4CAF50; color:white; padding:10px; text-decoration:none;">Finalizar compra</a>
    
@else
    <p>Tu carrito está vacío.</p>
    <a href="/productos" class="btn" style="display:inline-block; background:#4CAF50; color:white; padding:10px; text-decoration:none;">Ver productos</a>
@endif
@endsection