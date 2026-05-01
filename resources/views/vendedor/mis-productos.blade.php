@extends('layouts.app')

@section('title', 'Mis Productos - Vendedor')

@section('content')
<h1>Mis Productos</h1>

@if($productos->count() > 0)
    <table style="width:100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
            <tr>
                <td>{{ $producto->idProducto }}</td>
                <td>{{ $producto->NombreProducto }}</td>
                <td>${{ number_format($producto->Precio, 0, ',', '.') }}</td>
                <td>{{ $producto->Stock }}</td>
                <td>
                    <a href="/vendedor/productos/{{ $producto->idProducto }}/editar" style="background:#ff9800; color:white; padding:5px 10px; text-decoration:none;">✏️ Editar</a>
                    <form method="POST" action="/vendedor/productos/{{ $producto->idProducto }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background:#f44336; color:white; border:none; padding:5px 10px; cursor:pointer;" onclick="return confirm('¿Eliminar este producto?')">🗑️ Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No tienes productos cargados.</p>
    <a href="/vendedor/productos" class="btn" style="display:inline-block; background:#4CAF50; color:white; padding:10px; text-decoration:none;">Cargar mi primer producto</a>
@endif
@endsection