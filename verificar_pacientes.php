<?php
include 'conexion.php';

header('Content-Type: text/html; charset=utf-8');

echo "<h2>Verificación de datos de pacientes</h2>";
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #333; color: white;'>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Género (valor en BD)</th>
        <th>Fumador (valor en BD)</th>
        <th>Diabetes</th>
      </tr>";

$sql = "SELECT id_paciente, nombre_paciente, apellido_paciente, genero, fumador_paciente, diabetes_paciente FROM paciente ORDER BY id_paciente";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $genero_display = $row['genero'] === '' || $row['genero'] === null ? '<span style="color: red; font-weight: bold;">VACÍO</span>' : $row['genero'];
        $fumador_display = $row['fumador_paciente'] === '' || $row['fumador_paciente'] === null ? '<span style="color: red; font-weight: bold;">VACÍO</span>' : $row['fumador_paciente'];
        $diabetes_display = $row['diabetes_paciente'] === '' || $row['diabetes_paciente'] === null ? '<span style="color: orange;">VACÍO</span>' : $row['diabetes_paciente'];
        
        echo "<tr>";
        echo "<td>{$row['id_paciente']}</td>";
        echo "<td>{$row['nombre_paciente']}</td>";
        echo "<td>{$row['apellido_paciente']}</td>";
        echo "<td>{$genero_display}</td>";
        echo "<td>{$fumador_display}</td>";
        echo "<td>{$diabetes_display}</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='6'>No hay pacientes registrados</td></tr>";
}

echo "</table>";

echo "<br><br>";
echo "<h3>Valores esperados:</h3>";
echo "<ul>";
echo "<li><strong>Género:</strong> 'M' o 'F'</li>";
echo "<li><strong>Fumador:</strong> 'No fuma', 'Menos de 10/día', o 'Más de 10/día'</li>";
echo "<li><strong>Diabetes:</strong> 'Sí' o 'No'</li>";
echo "</ul>";

$conn->close();
?>
