<?php
include "conexion.php";

header('Content-Type: application/json');

// 1. Verificar si se proporcionó el ID de la radiografía en la petición
if (!isset($_POST['id_radiografia'])) {
    http_response_code(400); // 400 Bad Request
    echo json_encode([
        'success' => false,
        'message' => 'ID de la radiografía no proporcionado.'
    ]);
    exit;
}

$id_radiografia = intval($_POST['id_radiografia']);

try {
    // 2. Preparar la consulta SQL para eliminar la radiografía por su ID
    $query = $conn->prepare("DELETE FROM radiografia WHERE id_radiografia = ?");
    $query->bind_param("i", $id_radiografia);
    
    // 3. Ejecutar la consulta
    if ($query->execute()) {
        // Verificar si se eliminó alguna fila
        if ($query->affected_rows > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Radiografía eliminada con éxito.'
            ]);
        } else {
            http_response_code(404); // 404 Not Found
            echo json_encode([
                'success' => false,
                'message' => 'No se encontró la radiografía con el ID proporcionado.'
            ]);
        }
    } else {
        http_response_code(500); // 500 Internal Server Error
        echo json_encode([
            'success' => false,
            'message' => 'Error al ejecutar la eliminación: ' . $query->error
        ]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error en el servidor: ' . $e->getMessage()
    ]);
}
?>