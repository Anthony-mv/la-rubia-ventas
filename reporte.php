<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$hoy = date('Y-m-d');

// Total de facturas y total cobrado
$stmt = $conn->prepare("
    SELECT COUNT(*) AS total_facturas, 
           COALESCE(SUM(it.subtotal), 0) AS total_cobrado
    FROM facturas f
    LEFT JOIN items_factura it ON f.id = it.factura_id
    WHERE f.fecha = ?
");
$stmt->bind_param("s", $hoy);
$stmt->execute();
$resumen = $stmt->get_result()->fetch_assoc();

// Lista de facturas del día
$stmt = $conn->prepare("
    SELECT f.numero, f.fecha, f.comentario, c.nombre AS cliente, 
           SUM(it.subtotal) AS total
    FROM facturas f
    INNER JOIN clientes c ON f.cliente_id = c.id
    LEFT JOIN items_factura it ON f.id = it.factura_id
    WHERE f.fecha = ?
    GROUP BY f.id
    ORDER BY f.id DESC
");
$stmt->bind_param("s", $hoy);
$stmt->execute();
$facturas = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Diario - La Rubia</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            padding: 20px;
        }
        h2, h3 {
            color: #d2691e;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #f0a14b;
            color: white;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            color: #d2691e;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h2>Reporte del Día (<?php echo $hoy; ?>)</h2>
    <p><strong>Total de facturas:</strong> <?php echo $resumen['total_facturas']; ?></p>
    <p><strong>Total vendido:</strong> RD$<?php echo number_format($resumen['total_cobrado'], 2); ?></p>

    <h3>Facturas del día:</h3>
    <table>
        <thead>
            <tr>
                <th>Número</th>
                <th>Cliente</th>
                <th>Total</th>
                <th>Comentario</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $facturas->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['numero']); ?></td>
                <td><?php echo htmlspecialchars($row['cliente']); ?></td>
                <td>RD$<?php echo number_format($row['total'], 2); ?></td>
                <td><?php echo htmlspecialchars($row['comentario']); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a href="dashboard.php">← Volver al panel</a>
</body>
</html>
