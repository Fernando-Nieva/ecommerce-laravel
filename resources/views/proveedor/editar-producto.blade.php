@extends('layouts.app')

@section('title', 'Editar Stock')

@section('content')
<h1>Editar Producto / Actualizar Stock</h1>

<form method="POST" action="/proveedor/productos/{{ $producto->idProducto }}" style="max-width:500px;">
    @csrf
    @method('PUT')
    
    <div style="margin-bottom:15px;">
        <label>Categoría:</label><br>
        <select name="idCategoria" required style="width:100%; padding:8px;">
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->idCategoria }}" {{ $producto->idCategoria == $categoria->idCategoria ? 'selected' : '' }}>
                    {{ $categoria->NombreCategoria }}
                </option>
            @endforeach
        </select>
    </div>
    
    <div style="margin-bottom:15px;">
        <label>Nombre del Producto:</label><br>
        <input type="text" name="NombreProducto" value="{{ $producto->NombreProducto }}" required style="width:100%; padding:8px;">
    </div>
    
    <div style="margin-bottom:15px;">
        <label>Descripción:</label><br>
        <textarea name="Descripcion" rows="3" style="width:100%; padding:8px;">{{ $producto->Descripcion }}</textarea>
    </div>
    
    <div style="margin-bottom:15px;">
        <label>Precio:</label><br>
        <input type="number" name="Precio" step="0.01" value="{{ $producto->Precio }}" required style="width:100%; padding:8px;">
    </div>
    
    <div style="margin-bottom:15px;">
        <label>Stock (actual: {{ $producto->Stock }}):</label><br>
        <input type="number" name="Stock" value="{{ $producto->Stock }}" required style="width:100%; padding:8px;">
    </div>
    
    <button type="submit" style="background:#4CAF50; color:white; padding:10px 20px; border:none; cursor:pointer;">Actualizar Producto</button>
    <a href="/proveedor/mis-productos" style="margin-left:10px;">← Volver</a>
</form>
@endsection