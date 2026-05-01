<!DOCTYPE html>
<html>
<head>
    <title>Bienvenido - Ecommerce</title>
    <style>
        body { font-family: Arial; text-align: center; margin: 50px; }
        a { display: inline-block; margin: 10px; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
@auth
<div style="background: #333; color: white; padding: 10px; margin-bottom: 20px; display: flex; justify-content: space-between;">
    <div>
        👤 <strong>{{ Auth::user()->Nombre }}</strong> ({{ Auth::user()->roles->first()->NombreRol ?? 'Sin rol' }})
    </div>
    <div>
        <a href="/productos" style="color: white; margin-right: 15px;">🏠 Productos</a>
        <form method="POST" action="/logout" style="display: inline;">
            @csrf
            <button type="submit" style="background: #f44336; color: white; border: none; padding: 5px 10px; cursor: pointer;">Cerrar Sesión</button>
        </form>
    </div>
</div>
@endauth
<body>
    <h1>Bienvenido a Ecommerce</h1>
    <a href="/productos">Ver Productos</a>
    <a href="/login">Iniciar Sesión</a>
</body>

</html>
