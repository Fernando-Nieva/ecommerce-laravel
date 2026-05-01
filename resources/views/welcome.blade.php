@extends('layouts.app')

@section('title', 'Bienvenido')

@section('content')
<div style="text-align: center;">
    <h1>Bienvenido a Ecommerce</h1>
    <p>Tu tienda online de confianza</p>
    
    <div style="margin-top: 30px;">
        <a href="/productos" style="display: inline-block; margin: 10px; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px;">Ver Productos</a>
        
        @guest
            <a href="/login" style="display: inline-block; margin: 10px; padding: 10px 20px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px;">Iniciar Sesión</a>
            <a href="/registro" style="display: inline-block; margin: 10px; padding: 10px 20px; background: #FF9800; color: white; text-decoration: none; border-radius: 5px;">Registrarse</a>
        @endguest
    </div>
</div>
@endsection