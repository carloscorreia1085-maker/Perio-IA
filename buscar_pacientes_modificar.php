<?php
// buscar_pacientes_modificar.php
header('Content-Type: application/json');
include 'conexion.php';

$response = ['success' => false, 'patients' => []];
$searchTerm = isset($_POST['search']) ? $_POST['search'] : '';

if (!empty($searchTerm)) {
    // Usamos consultas preparadas para seguridad
    $sql = "SELECT id_paciente, nombre_paciente, apellido_paciente, cedula_paciente, telefono_paciente, fecha_nacimiento 
            FROM paciente 
            WHERE nombre_paciente LIKE ? OR apellido_paciente LIKE ? OR cedula_paciente LIKE ?
            ORDER BY apellido_paciente, nombre_paciente";

    $stmt = $conn->prepare($sql);
    $likeTerm = "%" . $searchTerm . "%";
    $stmt->bind_param("sss", $likeTerm, $likeTerm, $likeTerm);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $patients = [];
        while ($row = $result->fetch_assoc()) {
            $patients[] = $row;
        }
        $response['success'] = true;
        $response['patients'] = $patients;
    } else {
        $response['message'] = "Error en la búsqueda: " . $stmt->error;
    }
    $stmt->close();
}

$conn->close();
echo json_encode($response);
?>