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
        .logout-btn {
            background: #f44336;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 3px;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }
        .nav-links a:hover {
            color: #4CAF50;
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
    </style>
</head>
<body>
    <!-- Barra superior -->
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
            <a href="/productos">🏠 Inicio</a>
            @auth
                @if(Auth::user()->roles->first()->NombreRol == 'Vendedor')
                    <a href="/vendedor/productos">📦 Cargar Producto</a>
                @endif
                @if(Auth::user()->roles->first()->NombreRol == 'Administrador')
                    <a href="/admin">⚙️ Admin</a>
                @endif
                <a href="/carrito">🛒 Carrito</a>
                <form method="POST" action="/logout" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">🚪 Cerrar Sesión</button>
                </form>
            @endauth
            @guest
                <a href="/login">🔐 Iniciar Sesión</a>
                <a href="/registro">📝 Registrarse</a>
            @endguest
        </div>
    </div>
    
    <!-- Contenido -->
    <div class="container">
        @if(session('success'))
            <div style="background: #4CAF50; color: white; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div style="background: #f44336; color: white; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
                {{ session('error') }}
            </div>
        @endif
        
        @yield('content')
    </div>
</body>
</html>