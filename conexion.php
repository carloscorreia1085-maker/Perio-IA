<?php
$servername = "localhost"; // Cambia esto si tu servidor es diferente
$username = "root"; // Cambia esto si tu usuario es diferente
$password = ""; // Cambia esto si tu contraseña es diferente
$database = "periodontitis2"; // Cambia esto por el nombre de tu base de datos

// Crear conexión
$conn= new mysqli($servername, $username, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Configurar charset UTF-8 para manejar correctamente caracteres especiales
$conn->set_charset("utf8mb4");