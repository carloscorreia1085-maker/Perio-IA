<?php
// Script de prueba para verificar la foto del paciente
include 'conexion.php';

// Asegurar UTF-8
$conn->set_charset("utf8mb4");

// Obtener un paciente con foto
$sql = "SELECT id_paciente, nombre_paciente, apellido_paciente, 
        LENGTH(fotografia_paciente) as foto_size 
        FROM paciente 
        WHERE fotografia_paciente IS NOT NULL 
        LIMIT 1";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $paciente = $result->fetch_assoc();
    echo "<h2>Paciente encontrado con foto:</h2>";
    echo "<p><strong>ID:</strong> " . $paciente['id_paciente'] . "</p>";
    echo "<p><strong>Nombre:</strong> " . $paciente['nombre_paciente'] . " " . $paciente['apellido_paciente'] . "</p>";
    echo "<p><strong>Tamaño de foto:</strong> " . number_format($paciente['foto_size']) . " bytes</p>";
    echo "<p><a href='generar_pdf_paciente.php?id_paciente=" . $paciente['id_paciente'] . "' target='_blank' style='background:#2196F3; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; display:inline-block; margin-top:10px;'>📄 Generar PDF</a></p>";
} else {
    echo "<p style='color:red;'>No se encontraron pacientes con fotografía en la base de datos.</p>";
}

$conn->close();
?>
