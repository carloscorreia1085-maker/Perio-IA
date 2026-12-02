<?php
// Incluir el archivo de conexión a la base de datos
include "conexion.php";

header('Content-Type: application/json');

// Obtener los datos enviados desde JavaScript
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id_diagnostico']) || !isset($data['contenido_diagnostico'])) {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos.']);
    exit;
}

$id_diagnostico = $data['id_diagnostico'];
$nuevo_contenido = $data['contenido_diagnostico'];

// Preparar y ejecutar la consulta SQL de actualización
// CORRECCIÓN: Nombres de tabla y columnas correctos según get_diagnosticos.php
$sql = "UPDATE diagnostico SET descripcion_diagnostico = ? WHERE id_diagnostico = ?";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => 'Error en la preparación de la consulta: ' . $conn->error]);
    $conn->close();
    exit;
}

$stmt->bind_param("si", $nuevo_contenido, $id_diagnostico);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Diagnóstico actualizado con éxito.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'No se encontró el diagnóstico o no hubo cambios.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Error en la ejecución de la consulta: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>