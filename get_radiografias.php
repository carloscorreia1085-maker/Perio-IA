<?php

include "conexion.php";

header('Content-Type: application/json');

if (!isset($_GET['id_paciente'])) {
    echo json_encode([
        'success' => false,
        'message' => 'ID del paciente no proporcionado.'
    ]);
    exit;
}

$id_paciente = intval($_GET['id_paciente']);

try {
    // Consulta para obtener las radiografías del paciente
    $query = $conn->prepare("SELECT id_radiografia, fecha_subida, ruta_archivo FROM radiografia WHERE id_paciente = ?");
    $query->bind_param("i", $id_paciente);
    $query->execute();
    $result = $query->get_result();

    $radiografias = [];
    while ($row = $result->fetch_assoc()) {
        $radiografias[] = $row;
    }

    echo json_encode([
        'success' => true,
        'radiografias' => $radiografias
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener las radiografías: ' . $e->getMessage()
    ]);
}
?>