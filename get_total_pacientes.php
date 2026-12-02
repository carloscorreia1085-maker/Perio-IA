<?php
include "conexion.php";

header('Content-Type: application/json');

try {
    // Consulta para contar el número total de pacientes
    $query = "SELECT COUNT(*) AS total_pacientes FROM paciente";
    $result = $conn->query($query);

    if ($result) {
        $row = $result->fetch_assoc();
        echo json_encode(['success' => true, 'total_pacientes' => $row['total_pacientes']]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al obtener el total de pacientes.']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error en la consulta.', 'error' => $e->getMessage()]);
}
?>