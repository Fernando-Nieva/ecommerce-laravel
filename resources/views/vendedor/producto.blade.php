Set-Content -Path "resources\views\vendedor\producto.blade.php" -Value @'
<!DOCTYPE html>
<html>
<head>
    <title>Cargar Producto - Vendedor</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        form { max-width: 400px; margin: auto; }
        input, select, textarea { width: 100%; padding: 8px; margin: 5px 0; }
        button { background: #4CAF50; color: white; padding: 10px; width: 100%; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h1>Cargar Nuevo Producto</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <form method="POST" action="/vendedor/productos">
        @csrf

        <label>Categoría:</label>
        <select name="idCategoria" required>
            <option value="">Seleccionar</option>
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->idCategoria }}">{{ $categoria->NombreCategoria }}</option>
            @endforeach
        </select>

        <label>Nombre del Producto:</label>
        <input type="text" name="NombreProducto" required>

        <label>Descripción (opcional):</label>
        <textarea name="Descripcion" rows="3"></textarea>

        <label>Precio:</label>
        <input type="number" name="Precio" step="0.01" required>

        <label>Stock:</label>
        <input type="number" name="Stock" required>

        <button type="submit">Guardar Producto</button>
    </form>

    <br>
    <a href="/productos">← Volver a productos</a>
    <br><br>
    <form method="POST" action="/logout">
        @csrf
        <button type="submit">Cerrar Sesión</button>
    </form>
</body>
</html>
'@ -Encoding UTF8