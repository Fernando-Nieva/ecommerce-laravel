<!DOCTYPE html>
<html>
<head>
    <title>Editar Producto - Vendedor</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        form { max-width: 500px; margin: auto; }
        input, select, textarea { width: 100%; padding: 8px; margin: 5px 0 15px 0; }
        button { background: #4CAF50; color: white; padding: 10px; width: 100%; border: none; cursor: pointer; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
<a href="/vendedor/mis-productos" style="color: white; margin-right: 15px;">📦 Mis productos</a>
@auth
<div style="background: #333; color: white; padding: 10px; margin-bottom: 20px; display: flex; justify-content: space-between;">
    <div>👤 <strong>{{ Auth::user()->Nombre }}</strong> ({{ Auth::user()->roles->first()->NombreRol ?? 'Sin rol' }})</div>
    <div>
        <a href="/productos" style="color: white; margin-right: 15px;">🏠 Productos</a>
        <a href="/vendedor/mis-productos" style="color: white; margin-right: 15px;">📦 Mis productos</a>
        <form method="POST" action="/logout" style="display: inline;">
            @csrf
            <button type="submit" style="background: #f44336; color: white; border: none; padding: 5px 10px; cursor: pointer;">Cerrar Sesión</button>
        </form>
    </div>
</div>
@endauth

<h1>Editar Producto</h1>

<form method="POST" action="/vendedor/productos/{{ $producto->idProducto }}">
    @csrf
    @method('PUT')
    
    <label>Categoría:</label>
    <select name="idCategoria" required>
        @foreach($categorias as $categoria)
            <option value="{{ $categoria->idCategoria }}" {{ $producto->idCategoria == $categoria->idCategoria ? 'selected' : '' }}>
                {{ $categoria->NombreCategoria }}
            </option>
        @endforeach
    </select>
    
    <label>Nombre del Producto:</label>
    <input type="text" name="NombreProducto" value="{{ $producto->NombreProducto }}" required>
    
    <label>Descripción:</label>
    <textarea name="Descripcion" rows="3">{{ $producto->Descripcion }}</textarea>
    
    <label>Precio:</label>
    <input type="number" name="Precio" step="0.01" value="{{ $producto->Precio }}" required>
    
    <label>Stock:</label>
    <input type="number" name="Stock" value="{{ $producto->Stock }}" required>
    
    <button type="submit">Actualizar Producto</button>
</form>

<br>
<a href="/vendedor/mis-productos">← Volver a mis productos</a>

</body>
</html>