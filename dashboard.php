<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Principal - La Rubia</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .dashboard {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        .dashboard h2 {
            color: #d2691e;
            margin-bottom: 25px;
            font-size: 26px;
        }

        .dashboard a {
            display: block;
            margin: 12px auto;
            padding: 12px;
            background-color: #d2691e;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            width: 100%;
            max-width: 300px;
            transition: background 0.3s;
        }

        .dashboard a:hover {
            background-color: #b55a1a;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['user']); ?> 👋</h2>

        <a href="factura.php">🧾 Registrar Factura</a>
        <a href="reporte.php">📊 Ver Reporte Diario</a>
        <a href="logout.php">🚪 Cerrar Sesión</a>
    </div>
</body>
</html>
