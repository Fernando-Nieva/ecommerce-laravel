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
        .btn { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px; }
        .logout-btn { background: #f44336; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Lista de Productos</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
        </tr>
        @foreach($productos as $producto)
        <tr>
            <td>{{ $producto->idProducto }}</td>
            <td>{{ $producto->NombreProducto }}</td>
            <td>${{ number_format($producto->Precio, 0, ',', '.') }}</td>
            <td>{{ $producto->Stock }}</td>
        </tr>
        @endforeach
    </table>
    
    <br>
    
    @auth
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="btn logout-btn">Cerrar Sesión</button>
        </form>
    @endauth
    
    @guest
        <a href="/login" class="btn">Iniciar Sesión</a>
        <a href="/register" class="btn">Registrarse</a>
    @endguest
</body>
</html>
