<?php
// mostrar_foto_paciente.php
// Script para mostrar las fotografías de los pacientes

session_start();
require_once 'conexion.php';

// Verificar si se proporcionó el ID del paciente
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("HTTP/1.0 404 Not Found");
    exit('ID de paciente no proporcionado');
}

$id_paciente = intval($_GET['id']);

try {
    // Obtener la fotografía del paciente
    $stmt = $conn->prepare("SELECT fotografia_paciente FROM paciente WHERE id_paciente = ?");
    $stmt->bind_param("i", $id_paciente);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        header("HTTP/1.0 404 Not Found");
        exit('Paciente no encontrado');
    }
    
    $row = $result->fetch_assoc();
    $fotografia = $row['fotografia_paciente'];
    
    if (empty($fotografia)) {
        // Si no hay foto, mostrar una imagen por defecto
        header("HTTP/1.0 404 Not Found");
        exit('No hay fotografía disponible');
    }
    
    // Detectar el tipo de imagen
    $imageInfo = getimagesizefromstring($fotografia);
    if ($imageInfo === false) {
        header("HTTP/1.0 500 Internal Server Error");
        exit('Imagen corrupta');
    }
    
    $mimeType = $imageInfo['mime'];
    
    // Configurar headers para mostrar la imagen
    header("Content-Type: $mimeType");
    header("Content-Length: " . strlen($fotografia));
    header("Cache-Control: public, max-age=31536000"); // Cache por 1 año
    
    // Mostrar la imagen
    echo $fotografia;
    
} catch (Exception $e) {
    error_log('Error en mostrar_foto_paciente.php: ' . $e->getMessage());
    header("HTTP/1.0 500 Internal Server Error");
    exit('Error interno del servidor');
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}
?>