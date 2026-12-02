<?php
include 'conexion.php';

// Obtener el primer paciente con foto
$sql = "SELECT id_paciente, nombre_paciente, apellido_paciente, 
        LENGTH(fotografia_paciente) as foto_size 
        FROM paciente 
        WHERE fotografia_paciente IS NOT NULL 
        LIMIT 5";

$result = $conn->query($sql);

echo "<h2>Pacientes con fotografía en la base de datos:</h2>";

if ($result && $result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Nombre</th><th>Tamaño Foto (bytes)</th><th>Acción</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id_paciente'] . "</td>";
        echo "<td>" . $row['nombre_paciente'] . " " . $row['apellido_paciente'] . "</td>";
        echo "<td>" . number_format($row['foto_size']) . " bytes</td>";
        echo "<td><a href='generar_pdf_paciente.php?id_paciente=" . $row['id_paciente'] . "' target='_blank'>Ver PDF</a></td>";
        echo "</tr>";
    }
    
    echo "</table>";
} else {
    echo "<p style='color: red;'>No se encontraron pacientes con fotografía.</p>";
    echo "<p>Verifica que la columna 'fotografia_paciente' tenga datos BLOB.</p>";
}

$conn->close();
?>
