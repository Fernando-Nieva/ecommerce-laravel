<!DOCTYPE html>
<html>
<head>
    <title>Productos - Ecommerce</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .btn { display: inline-block; padding: 5px 10px; background: #4CAF50; color: white; text-decoration: none; border: none; cursor: pointer; }
        .carrito-btn { margin-top: 20px; }
        .cantidad-input { width: 60px; }
    </style>
</head>
@auth
<div style="background: #333; color: white; padding: 10px; margin-bottom: 20px; display: flex; justify-content: space-between;">
    <div>
        👤 <strong>{{ Auth::user()->Nombre }}</strong> ({{ Auth::user()->roles->first()->NombreRol ?? 'Sin rol' }})
    </div>
    <div>
      <a href="/productos" style="color: white; margin-right: 15px;">🏠 Productos</a>
<a href="/mis-pedidos" style="color: white; margin-right: 15px;">📦 Mis pedidos</a>
        <form method="POST" action="/logout" style="display: inline;">
            @csrf
            <button type="submit" style="background: #f44336; color: white; border: none; padding: 5px 10px; cursor: pointer;">Cerrar Sesión</button>
        </form>
    </div>
</div>
@endauth
<body>
    <h1>Lista de Productos</h1>
    
    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif
    
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            @auth
                <th>Acción</th>
            @endauth
        </tr>
        @foreach($productos as $producto)
        <tr>
            <td>{{ $producto->idProducto }}</td>
            <td>{{ $producto->NombreProducto }}</td>
            <td>${{ number_format($producto->Precio, 0, ',', '.') }}</td>
            <td>{{ $producto->Stock }}</td>
            @auth
                <td>
                    <form method="POST" action="{{ route('carrito.agregar') }}">
                        @csrf
                        <input type="hidden" name="idProducto" value="{{ $producto->idProducto }}">
                        <input type="number" name="cantidad" value="1" min="1" max="{{ $producto->Stock }}" class="cantidad-input">
                        <button type="submit" class="btn">Agregar</button>
                    </form>
                </td>
            @endauth
        </tr>
        @endforeach
    </table>
    
    <br>
    
    @auth
        <a href="/carrito" class="btn carrito-btn">Ver Carrito</a>
        <form method="POST" action="/logout" style="display: inline;">
            @csrf
            <button type="submit" class="btn" style="background:#f44336">Cerrar Sesión</button>
        </form>
    @endauth
    
    @guest
        <a href="/login" class="btn">Iniciar Sesión</a>
        <a href="/register" class="btn">Registrarse</a>
    @endguest
</body>
</html>