@extends('layouts.app')

@section('title', 'Cargar Producto')

@section('content')
<h1>Cargar Nuevo Producto</h1>

<form method="POST" action="/vendedor/productos" style="max-width:500px;">
    @csrf

    <div style="margin-bottom:15px;">
        <label>Categoría:</label><br>
        <select name="idCategoria" required style="width:100%; padding:8px;">
            <option value="">Seleccionar</option>
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->idCategoria }}">{{ $categoria->NombreCategoria }}</option>
            @endforeach
        </select>
    </div>

    <div style="margin-bottom:15px;">
        <label>Nombre del Producto:</label><br>
        <input type="text" name="NombreProducto" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Descripción (opcional):</label><br>
        <textarea name="Descripcion" rows="3" style="width:100%; padding:8px;"></textarea>
    </div>

    <div style="margin-bottom:15px;">
        <label>Precio:</label><br>
        <input type="number" name="Precio" step="0.01" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Stock:</label><br>
        <input type="number" name="Stock" required style="width:100%; padding:8px;">
    </div>

    <button type="submit" style="background:#4CAF50; color:white; padding:10px 20px; border:none; cursor:pointer;">Guardar Producto</button>
</form>
@endsection