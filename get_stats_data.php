<?php
include "conexion.php";
header('Content-Type: application/json');

$response = [
    'success' => false,
    'total_patients' => 0,
    'total_diagnoses' => 0,
    'total_radiographies' => 0,
    'total_appointments' => 0,
    'diagnoses_by_date' => [],
    'latest_patients' => []
];

try {
    // 1. Total Pacientes
    $res = $conn->query("SELECT COUNT(*) as total FROM paciente");
    if ($res) {
        $row = $res->fetch_assoc();
        $response['total_patients'] = (int)$row['total'];
    }

    // 2. Total Diagnósticos
    $res = $conn->query("SELECT COUNT(*) as total FROM diagnostico");
    if ($res) {
        $row = $res->fetch_assoc();
        $response['total_diagnoses'] = (int)$row['total'];
    }

    // 3. Total Radiografías
    $res = $conn->query("SELECT COUNT(*) as total FROM radiografia");
    if ($res) {
        $row = $res->fetch_assoc();
        $response['total_radiographies'] = (int)$row['total'];
    }

    // 4. Citas de Hoy
    $res = $conn->query("SELECT COUNT(*) as total FROM citas WHERE DATE(fecha_hora_cita) = CURDATE()");
    if ($res) {
        $row = $res->fetch_assoc();
        $response['total_appointments'] = (int)$row['total'];
    }

    // 4. Diagnósticos por fecha (últimos 15 días con actividad)
    $res = $conn->query("
        SELECT DATE(fecha_diagnostico) as fecha, COUNT(*) as cantidad 
        FROM diagnostico 
        GROUP BY DATE(fecha_diagnostico) 
        ORDER BY fecha DESC 
        LIMIT 15
    ");
    if ($res) {
        $dates = [];
        while ($row = $res->fetch_assoc()) {
            $dates[] = [
                'fecha' => $row['fecha'],
                'cantidad' => (int)$row['cantidad']
            ];
        }
        $response['diagnoses_by_date'] = array_reverse($dates);
    }

    // 5. Últimos 5 pacientes registrados
    $res = $conn->query("SELECT nombre_paciente, apellido_paciente, fecha_registro FROM paciente ORDER BY id_paciente DESC LIMIT 5");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $response['latest_patients'][] = [
                'nombre' => $row['nombre_paciente'] . ' ' . $row['apellido_paciente'],
                'fecha' => $row['fecha_registro']
            ];
        }
    }

    $response['success'] = true;
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
$conn->close();
?>
