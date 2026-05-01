@extends('layouts.app')

@section('title', 'Gestión de Stock - Proveedor')

@section('content')
<h1>📊 Gestión de Stock</h1>

@if($productos->count() > 0)
    <table style="width:100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
            <tr style="{{ $producto->Stock < 10 ? 'background-color: #ffeb3b;' : '' }}">
                <td>{{ $producto->idProducto }}</td>
                <td>{{ $producto->NombreProducto }}</td>
                <td>${{ number_format($producto->Precio, 0, ',', '.') }}</td>
                <td>{{ $producto->Stock }}</td>
                <td>
                    @if($producto->Stock < 10)
                        <span style="color: red;">⚠️ Stock bajo</span>
                    @else
                        <span style="color: green;">✅ Normal</span>
                    @endif
                </td>
                <td>
                    <a href="/proveedor/productos/{{ $producto->idProducto }}/editar" style="background:#ff9800; color:white; padding:5px 10px; text-decoration:none;">✏️ Editar stock</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No hay productos en el sistema.</p>
@endif
@endsection