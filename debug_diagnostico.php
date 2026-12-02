<?php
include "conexion.php";

echo "<h1>Debug Diagnósticos</h1>";

$searchTerm = "Carlos"; // General search to see what we have
echo "<h2>Buscando pacientes con nombre parcia: '$searchTerm'</h2>";

$sql = "SELECT * FROM paciente WHERE nombre_paciente LIKE '%$searchTerm%' OR apellido_paciente LIKE '%$searchTerm%'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<hr>";
        echo "ID: " . $row["id_paciente"] . "<br>";
        echo "Nombre: " . $row["nombre_paciente"] . "<br>";
        echo "Apellido: " . $row["apellido_paciente"] . "<br>";
        echo "Concatenado: " . $row["nombre_paciente"] . " " . $row["apellido_paciente"] . "<br>";
        
        // Check diagnosis for this patient
        $sqlDiag = "SELECT * FROM diagnostico WHERE id_paciente = " . $row["id_paciente"];
        $resDiag = $conn->query($sqlDiag);
        echo "<strong>Diagnósticos encontrados: " . $resDiag->num_rows . "</strong><br>";
        while($d = $resDiag->fetch_assoc()) {
            echo "- " . $d["descripcion_diagnostico"] . " (" . $d["fecha_diagnostico"] . ")<br>"; 
        }
    }
} else {
    echo "No se encontraron pacientes.";
}
?>
