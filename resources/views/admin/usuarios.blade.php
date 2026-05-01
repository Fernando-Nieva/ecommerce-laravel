<!DOCTYPE html>
<html>
<head>
    <title>Usuarios - Administración</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .btn { background: #4CAF50; color: white; padding: 5px 10px; text-decoration: none; }
    </style>
</head>
<body>

@auth
<div style="background: #333; color: white; padding: 10px; margin-bottom: 20px; display: flex; justify-content: space-between;">
    <div>👤 <strong>{{ Auth::user()->Nombre }}</strong> ({{ Auth::user()->roles->first()->NombreRol ?? 'Sin rol' }})</div>
    <div>
        <a href="/productos" style="color: white; margin-right: 15px;">🏠 Productos</a>
        <a href="/admin" style="color: white; margin-right: 15px;">⚙️ Panel</a>
        <form method="POST" action="/logout" style="display: inline;">
            @csrf
            <button type="submit" style="background: #f44336; color: white; border: none; padding: 5px 10px; cursor: pointer;">Cerrar Sesión</button>
        </form>
    </div>
</div>
@endauth

<h1>Lista de Usuarios</h1>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Usuario</th>
            <th>Rol</th>
        </tr>
    </thead>
    <tbody>
        @foreach($usuarios as $usuario)
        <tr>
            <td>{{ $usuario->idPersona }}</td>
            <td>{{ $usuario->Nombre }} {{ $usuario->Apellido }}</td>
            <td>{{ $usuario->Email }}</td>
            <td>{{ $usuario->username }}</td>
            <td>{{ $usuario->roles->first()->NombreRol ?? 'Sin rol' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>
<a href="/admin" class="btn">← Volver al panel</a>

</body>
</html>