<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Incluye la conexión
require_once "conexion.php";

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Verificar que se recibió el ID del paciente
if (!isset($_GET['id_paciente'])) {
    echo json_encode(['success' => false, 'message' => 'ID de paciente requerido']);
    exit;
}

$id_paciente = $_GET['id_paciente'];

// Obtener información del paciente
$stmt = $conn->prepare("SELECT nombre_paciente, apellido_paciente FROM paciente WHERE id_paciente = ?");
$stmt->bind_param("i", $id_paciente);
$stmt->execute();
$result = $stmt->get_result();
$paciente = $result->fetch_assoc();
$stmt->close();

if (!$paciente) {
    echo json_encode(['success' => false, 'message' => 'Paciente no encontrado']);
    exit;
}

// Obtener periodontogramas del paciente
$stmt = $conn->prepare("SELECT 
                            id,
                            nombre_archivo,
                            ruta_archivo,
                            fecha_subida,
                            tamaño_archivo,
                            fecha_modificacion
                        FROM periodontogramas 
                        WHERE id_paciente = ? 
                        ORDER BY fecha_subida DESC");
$stmt->bind_param("i", $id_paciente);
$stmt->execute();
$result = $stmt->get_result();

$periodontogramas_formateados = [];
while ($periodontograma = $result->fetch_assoc()) {
    $periodontogramas_formateados[] = [
        'id' => $periodontograma['id'],
        'nombre_archivo' => $periodontograma['nombre_archivo'],
        'ruta_archivo' => $periodontograma['ruta_archivo'],
        'fecha_subida' => date('d/m/Y H:i', strtotime($periodontograma['fecha_subida'])),
        'fecha_subida_raw' => $periodontograma['fecha_subida'],
        'tamaño_archivo' => $periodontograma['tamaño_archivo'],
        'tamaño_formateado' => formatBytes($periodontograma['tamaño_archivo']),
        'fecha_modificacion' => $periodontograma['fecha_modificacion'] ? 
            date('d/m/Y H:i', strtotime($periodontograma['fecha_modificacion'])) : null
    ];
}
$stmt->close();

echo json_encode([
    'success' => true,
    'paciente' => [
        'nombre' => $paciente['nombre_paciente'] . ' ' . $paciente['apellido_paciente']
    ],
    'periodontogramas' => $periodontogramas_formateados,
    'total' => count($periodontogramas_formateados)
]);

// Función auxiliar para formatear bytes
function formatBytes($bytes, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB');
    for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
        $bytes /= 1024;
    }
    return round($bytes, $precision) . ' ' . $units[$i];
}
?>