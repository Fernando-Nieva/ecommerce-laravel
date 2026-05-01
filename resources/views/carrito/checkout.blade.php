<!DOCTYPE html>
<html>
<head>
    <title>Finalizar Compra - Ecommerce</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .container { max-width: 600px; margin: auto; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .btn { display: inline-block; margin: 10px 0; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border: none; cursor: pointer; }
        .total { font-size: 20px; font-weight: bold; text-align: right; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input, select { width: 100%; padding: 8px; }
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
    <div class="container">
        <h1>Finalizar Compra</h1>
        
        @if(session('error'))
            <p style="color: red">{{ session('error') }}</p>
        @endif
        
        <h3>Productos</h3>
        <table>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Subtotal</th>
            </tr>
            @foreach($detalles as $detalle)
            <tr>
                <td>{{ $detalle->producto->NombreProducto }}</td>
                <td>{{ $detalle->Cantidad }}</td>
                <td>${{ number_format($detalle->PrecioUnitario, 0, ',', '.') }}</td>
                <td>${{ number_format($detalle->Subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </table>
        
        <div class="total">
            Total: ${{ number_format($carrito->TotalPedido, 0, ',', '.') }}
        </div>
        
        <h3>Datos de envío</h3>
        <form method="POST" action="/checkout/procesar">
            @csrf
            
            <div class="form-group">
                <label>Dirección</label>
                <input type="text" name="direccion" required value="San Martin 123">
            </div>
            
            <div class="form-group">
                <label>Ciudad</label>
                <input type="text" name="ciudad" required value="Formosa">
            </div>
            
            <div class="form-group">
                <label>Método de pago</label>
                <select name="metodo_pago" required>
                    <option value="1">Efectivo</option>
                    <option value="2">Tarjeta de crédito</option>
                    <option value="3">Transferencia bancaria</option>
                </select>
            </div>
            
            <button type="submit" class="btn">Confirmar Compra</button>
            <a href="/carrito" class="btn" style="background:#999">Volver al carrito</a>
        </form>
    </div>
</body>
