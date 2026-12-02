<?php
// ARCHIVO: obtener_paciente_por_id.php
include 'conexion.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id_paciente'])) {
    $id_paciente = $conn->real_escape_string($_GET['id_paciente']);
    
    // Obtener todos los datos del paciente incluyendo la foto
    $sql = "SELECT id_paciente, nombre_paciente, apellido_paciente, cedula_paciente, 
                   telefono_paciente, fecha_nacimiento, genero, correo_paciente, diabetes_paciente, 
                   fumador_paciente, alergias_paciente, fotografia_paciente 
            FROM paciente 
            WHERE id_paciente = '$id_paciente'";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $patient = $result->fetch_assoc();
        
        // Si hay una foto, convertirla a base64 para enviarla al cliente
        if (!empty($patient['fotografia_paciente'])) {
            $patient['foto_base64'] = 'data:image/jpeg;base64,' . base64_encode($patient['fotografia_paciente']);
            // No enviamos los datos binarios directamente para no sobrecargar la respuesta
            unset($patient['fotografia_paciente']);
        }
        
        echo json_encode([
            'success' => true, 
            'patient' => $patient
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Paciente no encontrado']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID de paciente no proporcionado']);
}

$conn->close();
?>