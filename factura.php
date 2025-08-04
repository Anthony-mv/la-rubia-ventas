<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
require_once 'includes/db.php';

// Aquí iría el procesamiento POST si decides implementarlo.
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Factura - La Rubia</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .factura-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            max-width: 800px;
            margin: 40px auto;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .factura-container h2 {
            text-align: center;
            color: #d2691e;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #333;
        }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th,
        table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        table th {
            background-color: #f5f5f5;
        }

        .botones {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .botones button {
            flex: 1;
            padding: 12px;
            background-color: #d2691e;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .botones button:hover {
            background-color: #b55a1a;
        }

        .total {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
            text-align: right;
        }

        .add-item {
            margin-top: 10px;
            background: #5cacee;
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        .add-item:hover {
            background-color: #2f85d0;
        }
    </style>
</head>
<body>
    <div class="factura-container">
        <h2>Registrar Factura</h2>

        <form method="POST">
            <div class="form-group">
                <label>Código del Cliente</label>
                <input type="text" name="codigo_cliente" required>
            </div>

            <div class="form-group">
                <label>Nombre del Cliente</label>
                <input type="text" name="nombre_cliente" readonly placeholder="Juan Pérez">
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Artículo</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody id="tabla-articulos">
                    <tr>
                        <td><input type="text" name="articulo[]" required></td>
                        <td><input type="number" name="cantidad[]" min="1" value="1" required></td>
                        <td><input type="number" name="precio[]" min="0" step="0.01" value="0" required></td>
                        <td><input type="text" name="subtotal[]" readonly></td>
                    </tr>
                </tbody>
            </table>

            <button type="button" class="add-item" onclick="agregarFila()">+ Agregar otro artículo</button>

            <div class="form-group total">
                Total a Pagar: RD$ <span id="total">0.00</span>
            </div>

            <div class="form-group">
                <label>Comentario</label>
                <textarea name="comentario" rows="2"></textarea>
            </div>

            <div class="botones">
                <button type="submit">Guardar e Imprimir</button>
                <button type="button" onclick="location.reload()">Cancelar</button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('input', calcularTotales);
        
        function calcularTotales() {
            let total = 0;
            const filas = document.querySelectorAll('#tabla-articulos tr');
            filas.forEach(fila => {
                const cantidad = parseFloat(fila.querySelector('input[name="cantidad[]"]').value) || 0;
                const precio = parseFloat(fila.querySelector('input[name="precio[]"]').value) || 0;
                const subtotal = cantidad * precio;
                fila.querySelector('input[name="subtotal[]"]').value = subtotal.toFixed(2);
                total += subtotal;
            });
            document.getElementById('total').textContent = total.toFixed(2);
        }

        function agregarFila() {
            const tabla = document.getElementById('tabla-articulos');
            const fila = document.createElement('tr');
            fila.innerHTML = `
                <td><input type="text" name="articulo[]" required></td>
                <td><input type="number" name="cantidad[]" min="1" value="1" required></td>
                <td><input type="number" name="precio[]" min="0" step="0.01" value="0" required></td>
                <td><input type="text" name="subtotal[]" readonly></td>
            `;
            tabla.appendChild(fila);
        }

        // Inicializa totales al cargar
        calcularTotales();
    </script>
</body>
</html>
