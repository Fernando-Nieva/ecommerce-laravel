<!DOCTYPE html>
<html>
<head>
    <title>Mis Productos - Vendedor</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .btn { display: inline-block; padding: 5px 10px; background: #4CAF50; color: white; text-decoration: none; border: none; cursor: pointer; }
        .btn-danger { background: #f44336; }
        .btn-warning { background: #ff9800; }
    </style>
</head>
<body>

@auth
<div style="background: #333; color: white; padding: 10px; margin-bottom: 20px; display: flex; justify-content: space-between;">
    <div>👤 <strong>{{ Auth::user()->Nombre }}</strong> ({{ Auth::user()->roles->first()->NombreRol ?? 'Sin rol' }})</div>
    <div>
        <a href="/productos" style="color: white; margin-right: 15px;">🏠 Productos</a>
        <a href="/vendedor/productos" style="color: white; margin-right: 15px;">➕ Cargar producto</a>
        <form method="POST" action="/logout" style="display: inline;">
            @csrf
            <button type="submit" style="background: #f44336; color: white; border: none; padding: 5px 10px; cursor: pointer;">Cerrar Sesión</button>
        </form>
    </div>
</div>
@endauth

<h1>Mis Productos</h1>

@if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

@if($productos->count() > 0)
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>
        @foreach($productos as $producto)
        <tr>
            <td>{{ $producto->idProducto }}</td>
            <td>{{ $producto->NombreProducto }}</td>
            <td>${{ number_format($producto->Precio, 0, ',', '.') }}</td>
            <td>{{ $producto->Stock }}</td>
            <td>
                <a href="/vendedor/productos/{{ $producto->idProducto }}/editar" class="btn btn-warning">✏️ Editar</a>
                <form method="POST" action="/vendedor/productos/{{ $producto->idProducto }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar este producto?')">🗑️ Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@else
    <p>No tienes productos cargados.</p>
    <a href="/vendedor/productos" class="btn">Cargar mi primer producto</a>
@endif

<br><br>
<a href="/productos" class="btn">← Volver a tienda</a>

</body>
</html>