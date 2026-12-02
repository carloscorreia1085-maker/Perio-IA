<?php
include 'conexion.php';

echo "Checking Radiographies...\n";
$result = $conn->query("SELECT * FROM radiografia LIMIT 5");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id_radiografia'] . " - Path: " . $row['ruta_archivo'] . "\n";
    }
} else {
    echo "Error: " . $conn->error;
}
?>
