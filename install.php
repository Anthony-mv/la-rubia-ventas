<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'la_rubia';

// Crear conexión
$conn = new mysqli($host, $user, $pass, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Crear tabla de usuarios
$conn->query("CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)");

// Insertar usuario demo
$password = password_hash('tareafacil25', PASSWORD_DEFAULT);
$conn->query("INSERT IGNORE INTO usuarios (username, password) VALUES ('demo', '$password')");

// Crear tabla de clientes
$conn->query("CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) UNIQUE,
    nombre VARCHAR(100)
)");

// Crear tabla de facturas
$conn->query("CREATE TABLE IF NOT EXISTS facturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(50),
    fecha DATE,
    cliente_id INT,
    comentario TEXT,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
)");

// Crear tabla de items por factura
$conn->query("CREATE TABLE IF NOT EXISTS items_factura (
    id INT AUTO_INCREMENT PRIMARY KEY,
    factura_id INT,
    articulo VARCHAR(100),
    cantidad INT,
    precio DECIMAL(10,2),
    subtotal DECIMAL(10,2),
    FOREIGN KEY (factura_id) REFERENCES facturas(id)
)");

echo "¡Base de datos y tablas creadas con éxito!";
$conn->close();
?>
