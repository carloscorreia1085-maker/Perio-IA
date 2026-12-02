<?php
header('Content-Type: application/json');
require_once 'conexion.php';

// Verificar que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$search = isset($_POST['search']) ? trim($_POST['search']) : '';

try {
    if (empty($search)) {
        // Si no hay término de búsqueda, devolver todos los pacientes
        $stmt = $conn->prepare("SELECT id_paciente, nombre_paciente, apellido_paciente, cedula_paciente, telefono_paciente, edad, genero, correo_paciente FROM pacientes ORDER BY nombre_paciente, apellido_paciente LIMIT 50");
        $stmt->execute();
    } else {
        // Búsqueda por nombre, apellido o cédula
        $search_param = "%{$search}%";
        $stmt = $conn->prepare("
            SELECT id_paciente, nombre_paciente, apellido_paciente, cedula_paciente, telefono_paciente, edad, genero, correo_paciente 
            FROM pacientes 
            WHERE nombre_paciente LIKE ? 
            OR apellido_paciente LIKE ? 
            OR cedula_paciente LIKE ?
            OR CONCAT(nombre_paciente, ' ', apellido_paciente) LIKE ?
            ORDER BY nombre_paciente, apellido_paciente 
            LIMIT 50
        ");
        $stmt->bind_param("ssss", $search_param, $search_param, $search_param, $search_param);
        $stmt->execute();
    }
    
    $result = $stmt->get_result();
    $patients = [];
    
    while ($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }
    
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'patients' => $patients,
        'count' => count($patients)
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al buscar pacientes: ' . $e->getMessage()
    ]);
}

$conn->close();
?>