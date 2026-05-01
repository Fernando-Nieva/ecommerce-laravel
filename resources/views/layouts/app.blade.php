<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Ecommerce')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        
        /* Barra superior */
        .top-bar {
            background: #333;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-name {
            font-weight: bold;
            color: #4CAF50;
        }
        .user-role {
            font-size: 12px;
            color: #ccc;
        }
        .nav-links a, .nav-links form {
            display: inline-block;
            margin-left: 15px;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
        }
        .nav-links a:hover {
            color: #4CAF50;
        }
        .logout-btn {
            background: #f44336;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 3px;
        }
        
        /* Contenido principal */
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 5px;
        }
        
        h1 { margin-bottom: 20px; }
        .success { background: #4CAF50; color: white; padding: 10px; margin-bottom: 20px; border-radius: 5px; }
        .error { background: #f44336; color: white; padding: 10px; margin-bottom: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="top-bar">
        <div class="user-info">
            <span>👤</span>
            <div>
                <span class="user-name">{{ Auth::user()->Nombre ?? 'Invitado' }}</span>
                <div class="user-role">
                    Rol: 
                    @auth
                        {{ Auth::user()->roles->first()->NombreRol ?? 'Sin rol' }}
                    @endauth
                    @guest
                        Invitado
                    @endguest
                </div>
            </div>
        </div>
        <div class="nav-links">
            <a href="/">🏠 Inicio</a>
            
            @auth
                @php
                    $rol = Auth::user()->roles->first()->NombreRol ?? '';
                @endphp
                
                @if($rol == 'Cliente')
                    <a href="/carrito">🛒 Carrito</a>
                    <a href="/mis-pedidos">📦 Mis pedidos</a>
                    
                @elseif($rol == 'Vendedor')
                    <a href="/vendedor/mis-productos">📦 Mis productos</a>
                    <a href="/vendedor/productos">➕ Cargar producto</a>
                    
                @elseif($rol == 'Proveedor')
                    <a href="/proveedor/mis-productos">📊 Gestionar stock</a>
                    <a href="/proveedor/productos">➕ Cargar producto</a>
                    <a href="/productos">📦 Ver productos</a>
                    
                @elseif($rol == 'Administrador')
                    <a href="/admin">⚙️ Panel Admin</a>
                    <a href="/admin/ventas">📊 Ventas</a>
                    <a href="/productos">📦 Productos</a>
                @endif
                
                <form method="POST" action="/logout" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">🔓 Cerrar sesión</button>
                </form>
            @endauth
            
            @guest
                <a href="/login">🔐 Iniciar sesión</a>
                <a href="/registro">📝 Registrarse</a>
            @endguest
        </div>
    </div>
    
    <div class="container">
        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif
        
        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif
        
        @yield('content')
    </div>
</body>
</html>