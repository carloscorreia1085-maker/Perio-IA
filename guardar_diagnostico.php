<?php
include "conexion.php";

header('Content-Type: application/json');

$response = [
    'success' => false,
    'message' => 'Error desconocido'
];

try {
    // Verificar que es una petición POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido');
    }

    // Verificar que se recibieron los datos necesarios por POST
    if (!isset($_POST['id_paciente'])) {
        throw new Exception('ID de paciente no proporcionado');
    }

    if (!isset($_POST['descripcion_diagnostico'])) {
        throw new Exception('Descripción del diagnóstico no proporcionada');
    }

    if (!isset($_POST['fecha_diagnostico'])) {
        throw new Exception('Fecha del diagnóstico no proporcionada');
    }

    // Obtener y validar los datos
    $idPaciente = intval($_POST['id_paciente']);
    $descripcionDiagnostico = trim($_POST['descripcion_diagnostico']);
    $fechaDiagnostico = $_POST['fecha_diagnostico'];
    $idRadiografia = isset($_POST['id_radiografia']) && !empty($_POST['id_radiografia']) ? intval($_POST['id_radiografia']) : null;

    // Validaciones adicionales
    if ($idPaciente <= 0) {
        throw new Exception('ID de paciente inválido');
    }

    if (empty($descripcionDiagnostico)) {
        throw new Exception('La descripción del diagnóstico no puede estar vacía');
    }

    if (empty($fechaDiagnostico)) {
        throw new Exception('La fecha del diagnóstico no puede estar vacía');
    }

    // Validar formato de fecha
    $fecha = DateTime::createFromFormat('Y-m-d', $fechaDiagnostico);
    if (!$fecha || $fecha->format('Y-m-d') !== $fechaDiagnostico) {
        throw new Exception('Formato de fecha inválido');
    }

    // Verificar que el paciente existe
    $checkPatientQuery = "SELECT id_paciente FROM paciente WHERE id_paciente = ?";
    $checkStmt = $conn->prepare($checkPatientQuery);
    $checkStmt->bind_param("i", $idPaciente);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('El paciente especificado no existe');
    }
    $checkStmt->close();

    // Si se especificó una radiografía, verificar que existe y pertenece al paciente
    if ($idRadiografia !== null) {
        $checkRadiographyQuery = "SELECT id_radiografia FROM radiografia WHERE id_radiografia = ? AND id_paciente = ?";
        $checkRadStmt = $conn->prepare($checkRadiographyQuery);
        $checkRadStmt->bind_param("ii", $idRadiografia, $idPaciente);
        $checkRadStmt->execute();
        $radResult = $checkRadStmt->get_result();
        
        if ($radResult->num_rows === 0) {
            throw new Exception('La radiografía especificada no existe o no pertenece al paciente');
        }
        $checkRadStmt->close();
    }

    // Insertar el diagnóstico
    $insertQuery = "INSERT INTO diagnostico (id_paciente, descripcion_diagnostico, id_radiografia, fecha_diagnostico) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param("isis", $idPaciente, $descripcionDiagnostico, $idRadiografia, $fechaDiagnostico);
    
    if ($stmt->execute()) {
        $diagnosticoId = $conn->insert_id;
        $response['success'] = true;
        $response['message'] = 'Diagnóstico guardado correctamente';
        $response['diagnostico_id'] = $diagnosticoId;
        
        // Opcional: devolver información adicional del diagnóstico guardado
        $response['data'] = [
            'id_diagnostico' => $diagnosticoId,
            'id_paciente' => $idPaciente,
            'descripcion_diagnostico' => $descripcionDiagnostico,
            'id_radiografia' => $idRadiografia,
            'fecha_diagnostico' => $fechaDiagnostico
        ];
    } else {
        throw new Exception('Error al guardar el diagnóstico en la base de datos');
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    $response['error'] = $e->getMessage(); // Para debugging
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}

echo json_encode($response);
?>