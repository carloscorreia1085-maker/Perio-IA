<?php
header('Content-Type: application/json');
require_once 'conexion.php';

// Verificar que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Verificar que se haya enviado el ID del paciente
if (!isset($_POST['id_paciente'])) {
    echo json_encode(['success' => false, 'message' => 'ID de paciente requerido']);
    exit;
}

$id_paciente = intval($_POST['id_paciente']);

// Validar que el paciente exista
$stmt = $conn->prepare("SELECT id_paciente, nombre_paciente, apellido_paciente FROM pacientes WHERE id_paciente = ?");
$stmt->bind_param("i", $id_paciente);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'El paciente no existe']);
    exit;
}

$paciente = $result->fetch_assoc();
$stmt->close();

try {
    // Obtener todos los periodontogramas del paciente
    $stmt = $conn->prepare("
        SELECT 
            id, 
            nombre_archivo, 
            ruta_archivo, 
            tamaño_archivo, 
            fecha_subida, 
            fecha_modificacion,
            activo
        FROM periodontogramas 
        WHERE id_paciente = ? AND activo = 1 
        ORDER BY fecha_subida DESC
    ");
    
    $stmt->bind_param("i", $id_paciente);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $periodontograms = [];
    while ($row = $result->fetch_assoc()) {
        // Verificar si el archivo existe físicamente
        if (file_exists($row['ruta_archivo'])) {
            $periodontograms[] = $row;
        } else {
            // Si el archivo no existe, marcar como inactivo en la base de datos
            $update_stmt = $conn->prepare("UPDATE periodontogramas SET activo = 0 WHERE id = ?");
            $update_stmt->bind_param("i", $row['id']);
            $update_stmt->execute();
            $update_stmt->close();
        }
    }
    
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'periodontograms' => $periodontograms,
        'patient' => $paciente,
        'count' => count($periodontograms)
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener periodontogramas: ' . $e->getMessage()
    ]);
}

$conn->close();
?>