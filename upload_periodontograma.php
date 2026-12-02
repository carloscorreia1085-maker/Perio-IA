<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Incluye la conexión
require_once "conexion.php";

// Usar la conexión mysqli ($conn) de conexion.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Verificar que se recibieron los datos necesarios
if (!isset($_POST['id_paciente']) || !isset($_FILES['periodontograma'])) {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    exit;
}

$id_paciente = $_POST['id_paciente'];
$archivo = $_FILES['periodontograma'];

// Validaciones del archivo
if ($archivo['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'Error al subir el archivo']);
    exit;
}

// Verificar que sea un PDF
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime_type = finfo_file($finfo, $archivo['tmp_name']);
finfo_close($finfo);

if ($mime_type !== 'application/pdf') {
    echo json_encode(['success' => false, 'message' => 'Solo se aceptan archivos PDF']);
    exit;
}

// Verificar tamaño (10MB máximo)
if ($archivo['size'] > 10 * 1024 * 1024) {
    echo json_encode(['success' => false, 'message' => 'El archivo no puede superar los 10MB']);
    exit;
}

// Verificar que el paciente existe
$stmt = $conn->prepare("SELECT id_paciente, nombre_paciente, apellido_paciente FROM paciente WHERE id_paciente = ?");
$stmt->bind_param("i", $id_paciente);
$stmt->execute();
$result = $stmt->get_result();
$paciente = $result->fetch_assoc();
$stmt->close();

if (!$paciente) {
    echo json_encode(['success' => false, 'message' => 'Paciente no encontrado']);
    exit;
}

// Crear directorio si no existe
$upload_dir = 'uploads/periodontogramas/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Generar nombre único para el archivo
$extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
$nombre_archivo = 'periodontograma_' . $id_paciente . '_' . date('Y-m-d_H-i-s') . '.' . $extension;
$ruta_completa = $upload_dir . $nombre_archivo;

// Mover el archivo
if (!move_uploaded_file($archivo['tmp_name'], $ruta_completa)) {
    echo json_encode(['success' => false, 'message' => 'Error al guardar el archivo']);
    exit;
}

// Guardar información en la base de datos
// Guardar información en la base de datos (siempre inserta uno nuevo)
$stmt = $conn->prepare("INSERT INTO periodontogramas (id_paciente, nombre_archivo, ruta_archivo, fecha_subida, tamaño_archivo) VALUES (?, ?, ?, NOW(), ?)");
$stmt->bind_param("issi", $id_paciente, $archivo['name'], $ruta_completa, $archivo['size']);
$stmt->execute();
$stmt->close();
$mensaje = 'Periodontograma guardado exitosamente';

// ...existing code...
echo json_encode([
    'success' => true,
    'message' => $mensaje,
    'data' => [
        'id_paciente' => $id_paciente,
        'nombre_archivo' => $archivo['name'],
        'ruta_archivo' => $ruta_completa,
        'paciente' => $paciente['nombre_paciente'] . ' ' . $paciente['apellido_paciente']
    ]
]);
?>