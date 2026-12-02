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

    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) {
        $data = $_POST;
    }

    if (!isset($data['id'])) {
        throw new Exception('ID de periodontograma no proporcionado');
    }

    $id = intval($data['id']);

    // Primero obtener la ruta del archivo para eliminarlo físicamente
    $stmt = $conn->prepare("SELECT ruta_archivo FROM periodontogramas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $periodontograma = $result->fetch_assoc();
    $stmt->close();

    if (!$periodontograma) {
        throw new Exception('Periodontograma no encontrado');
    }

    $ruta_archivo = $periodontograma['ruta_archivo'];

    // Eliminar de la base de datos
    $stmt = $conn->prepare("DELETE FROM periodontogramas WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Eliminar el archivo físico si existe
        if (file_exists($ruta_archivo)) {
            unlink($ruta_archivo);
        }
        
        $response['success'] = true;
        $response['message'] = 'Periodontograma eliminado correctamente';
    } else {
        throw new Exception('Error al eliminar de la base de datos');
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
