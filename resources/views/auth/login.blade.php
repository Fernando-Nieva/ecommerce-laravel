Set-Content -Path "resources\views\auth\login.blade.php" -Value @'
<!DOCTYPE html>
<html>
<head>
    <title>Login - Ecommerce</title>
    <style>
        body { font-family: Arial; margin: 50px; }
        .container { max-width: 400px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        input { width: 100%; padding: 8px; margin: 5px 0 15px 0; }
        button { background: #4CAF50; color: white; padding: 10px; width: 100%; border: none; cursor: pointer; }
        .error { color: red; text-align: center; margin-bottom: 15px; }
        h1 { text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Iniciar Sesión</h1>
        
        @if($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif
        
        <form method="POST" action="/login">
            @csrf
            <label>Email o Nombre de Usuario:</label>
            <input type="text" name="login" value="{{ old('login') }}" required autofocus>
            
            <label>Contraseña:</label>
            <input type="password" name="password" required>
            
            <button type="submit">Ingresar</button>
        </form>
    </div>
</body>
</html>
'@ -Encoding UTF8