@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<h1>Lista de Productos</h1>

<table style="width:100%; border-collapse: collapse;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            @auth
                @if(Auth::user()->roles->first()->NombreRol == 'Cliente')
                    <th>Acción</th>
                @endif
            @endauth
        </tr>
    </thead>
    <tbody>
        @foreach($productos as $producto)
        <tr>
            <td>{{ $producto->idProducto }}</td>
            <td>{{ $producto->NombreProducto }}</td>
            <td>${{ number_format($producto->Precio, 0, ',', '.') }}</td>
            <td>{{ $producto->Stock }}</td>
            @auth
                @if(Auth::user()->roles->first()->NombreRol == 'Cliente')
                    <td>
                        <form method="POST" action="{{ route('carrito.agregar') }}" style="display: flex; gap: 5px;">
                            @csrf
                            <input type="hidden" name="idProducto" value="{{ $producto->idProducto }}">
                            <input type="number" name="cantidad" value="1" min="1" max="{{ $producto->Stock }}" style="width: 60px;">
                            <button type="submit" style="background:#4CAF50; color:white; border:none; padding:5px 10px;">Agregar</button>
                        </form>
                    </td>
                @endif
            @endauth
        </tr>
        @endforeach
    </tbody>
</table>
@endsection