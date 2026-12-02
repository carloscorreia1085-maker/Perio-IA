<?php
header('Content-Type: application/json');

// Incluir el archivo de conexión a la base de datos
require_once 'conexion.php';

// Validar que se recibió un ID de paciente y al menos un archivo
if (!isset($_POST['id_paciente']) || empty($_FILES['file'])) {
    echo json_encode(['success' => false, 'message' => 'ID de paciente o archivos no recibidos.']);
    exit;
}

$patientId = $_POST['id_paciente'];
$uploadedFiles = $_FILES['file'];
$uploadDir = 'uploads/radiografias/'; // Directorio donde se guardarán las imágenes
$results = [];

// Crear directorio si no existe
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Procesar cada archivo subido
foreach ($uploadedFiles['tmp_name'] as $key => $tmpName) {
    $fileName = basename($uploadedFiles['name'][$key]);
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $newFileName = uniqid() . '_' . $patientId . '.' . $fileExtension; // Ejemplo: "65f3a2b1_123.jpg"
    $filePath = $uploadDir . $newFileName;

    // Validar que el archivo sea una imagen
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($fileExtension, $allowedTypes)) {
        $results[] = ['success' => false, 'message' => "El archivo $fileName no es una imagen válida."];
        continue;
    }

    // Mover el archivo al directorio de destino
    if (move_uploaded_file($tmpName, $filePath)) {
        // Guardar en la base de datos
        $stmt = $conn->prepare("INSERT INTO radiografia (id_paciente, ruta_archivo, fecha_subida) VALUES (?, ?, NOW())");
        $stmt->bind_param("is", $patientId, $filePath);
        
        if ($stmt->execute()) {
            $results[] = ['success' => true, 'message' => "Archivo $fileName subido correctamente.", 'path' => $filePath];
        } else {
            $results[] = ['success' => false, 'message' => "Error al guardar en la base de datos: " . $stmt->error];
        }
        
        $stmt->close();
    } else {
        $results[] = ['success' => false, 'message' => "Error al subir el archivo $fileName."];
    }
}

// Verificar si todos los archivos se subieron correctamente
$allSuccess = !in_array(false, array_column($results, 'success'));

// Cerrar conexión a la base de datos
$conn->close();


?>