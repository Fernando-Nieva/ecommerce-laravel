@extends('layouts.app')

@section('title', 'Panel de Administración')

@section('content')
<h1>Panel de Administración</h1>

<h2>Usuarios</h2>
<table style="width:100%; border-collapse: collapse;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Usuario</th>
            <th>Rol actual</th>
            <th>Cambiar rol</th>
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
            <td>
                <form method="POST" action="/admin/usuario/{{ $usuario->idPersona }}/rol">
                    @csrf
                    <select name="rol_id">
                        @foreach($roles as $rol)
                            <option value="{{ $rol->idRol }}" {{ ($usuario->roles->first()->idRol ?? '') == $rol->idRol ? 'selected' : '' }}>
                                {{ $rol->NombreRol }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" style="background:#4CAF50; color:white; border:none; padding:5px 10px;">Actualizar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>
<a href="/admin/ventas" style="display:inline-block; background:#4CAF50; color:white; padding:10px; text-decoration:none;">Ver ventas</a>
@endsection