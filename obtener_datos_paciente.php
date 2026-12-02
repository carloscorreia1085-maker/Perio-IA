<?php
// obtener_datos_paciente.php
header('Content-Type: application/json');
include 'conexion.php';

$response = ['success' => false];
$patientId = isset($_POST['id_paciente']) ? intval($_POST['id_paciente']) : 0;

if ($patientId > 0) {
    // Usamos una consulta preparada para obtener todos los datos
    $sql = "SELECT * FROM paciente WHERE id_paciente = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $patientId);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $response['success'] = true;
            $response['patient'] = $result->fetch_assoc();
        } else {
            $response['message'] = 'Paciente no encontrado.';
        }
    } else {
        $response['message'] = 'Error al ejecutar la consulta: ' . $stmt->error;
    }
    $stmt->close();
} else {
    $response['message'] = 'ID de paciente no válido.';
}

$conn->close();
echo json_encode($response);
?>