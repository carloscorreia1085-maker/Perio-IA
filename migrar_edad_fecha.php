<?php
include 'conexion.php';

// 1. Eliminar columna edad (si existe)
$sql_drop = "ALTER TABLE paciente DROP COLUMN edad";
if ($conexion->query($sql_drop) === TRUE) {
    echo "Columna 'edad' eliminada correctamente.<br>";
} else {
    // Si falla puede ser que no exista, no es crítico
    echo "Nota sobre DROP edad: " . $conexion->error . "<br>";
}

// 2. Añadir columna fecha_nacimiento (si no existe)
// Primero chequeamos si existe para evitar error fatal
$sql_check = "SHOW COLUMNS FROM paciente LIKE 'fecha_nacimiento'";
$result = $conexion->query($sql_check);

if ($result->num_rows == 0) {
    $sql_add = "ALTER TABLE paciente ADD COLUMN fecha_nacimiento DATE";
    if ($conexion->query($sql_add) === TRUE) {
        echo "Columna 'fecha_nacimiento' añadida correctamente.<br>";
    } else {
        echo "Error al añadir 'fecha_nacimiento': " . $conexion->error . "<br>";
    }
} else {
    echo "La columna 'fecha_nacimiento' ya existe.<br>";
}

echo "Migración de estructura completada según solicitud.";
$conexion->close();
?>
