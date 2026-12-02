<?php
include "conexion.php";

header('Content-Type: application/json');

$response = [
    'success' => false,
    'message' => 'Error desconocido'
];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido');
    }

    // Recibir datos (puede ser JSON o POST standard)
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) {
        $data = $_POST;
    }

    if (!isset($data['id_diagnostico'])) {
        throw new Exception('ID de diagnóstico no proporcionado');
    }

    $idDiagnostico = intval($data['id_diagnostico']);
    
    // Preparar la consulta
    $query = "DELETE FROM diagnostico WHERE id_diagnostico = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $idDiagnostico);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $response['success'] = true;
            $response['message'] = 'Diagnóstico eliminado correctamente';
        } else {
            throw new Exception('No se encontró el diagnóstico o ya fue eliminado');
        }
    } else {
        throw new Exception('Error al ejecutar la eliminación: ' . $stmt->error);
    }
    
    $stmt->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}

echo json_encode($response);
?>
