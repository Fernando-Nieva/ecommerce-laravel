<!DOCTYPE html>
<html>
<head>
    <title>Panel de Administración</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .btn { display: inline-block; padding: 5px 10px; background: #4CAF50; color: white; text-decoration: none; border: none; cursor: pointer; }
        .success { color: green; }
    </style>
</head>
<body>
    <h1>Panel de Administración</h1>
    
    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif
    
    <h2>Usuarios</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Usuario</th>
            <th>Rol actual</th>
            <th>Cambiar rol</th>
        </tr>
        @foreach($usuarios as $usuario)
        <tr>
            <td>{{ $usuario->idPersona }}</td>
            <td>{{ $usuario->Nombre }} {{ $usuario->Apellido }}</td>
            <td>{{ $usuario->Email }}</td>
            <td>{{ $usuario->username }}</td>
            <td>{{ $usuario->roles->first()->NombreRol ?? 'Sin rol' }}</td>
            <td>
                <form method="POST" action="/admin/usuario/{{ $usuario->idPersona }}/rol">
                    @csrf
                    <select name="rol_id">
                        @foreach($roles as $rol)
                            <option value="{{ $rol->idRol }}" {{ $usuario->roles->first()->idRol ?? '' == $rol->idRol ? 'selected' : '' }}>
                                {{ $rol->NombreRol }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn">Actualizar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    
    <br>
    <a href="/productos" class="btn">Ver tienda</a>
    <a href="/admin/ventas" class="btn">Ver ventas</a>
    <br><br>
    <form method="POST" action="/logout">
        @csrf
        <button type="submit" class="btn" style="background:#f44336">Cerrar Sesión</button>
    </form>
</body>
</html>