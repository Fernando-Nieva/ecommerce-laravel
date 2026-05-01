@extends('layouts.app')

@section('title', 'Finalizar Compra')

@section('content')
<h1>Finalizar Compra</h1>

<h3>Productos</h3>
<table style="width:100%; border-collapse: collapse;">
    <thead>
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio</th>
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

<div style="font-size:20px; font-weight:bold; text-align:right; margin:20px 0;">
    Total: ${{ number_format($carrito->TotalPedido, 0, ',', '.') }}
</div>

<h3>Datos de envío</h3>
<form method="POST" action="/checkout/procesar">
    @csrf
    
    <div style="margin-bottom:15px;">
        <label>Dirección:</label>
        <input type="text" name="direccion" required value="San Martin 123" style="width:100%; padding:8px;">
    </div>
    
    <div style="margin-bottom:15px;">
        <label>Ciudad:</label>
        <input type="text" name="ciudad" required value="Formosa" style="width:100%; padding:8px;">
    </div>
    
    <div style="margin-bottom:15px;">
        <label>Método de pago:</label>
        <select name="metodo_pago" required style="width:100%; padding:8px;">
            <option value="1">Efectivo</option>
            <option value="2">Tarjeta de crédito</option>
            <option value="3">Transferencia bancaria</option>
        </select>
    </div>
    
    <button type="submit" style="background:#4CAF50; color:white; padding:10px 20px; border:none; cursor:pointer;">Confirmar Compra</button>
    <a href="/carrito" style="margin-left:10px;">Volver al carrito</a>
</form>
@endsection