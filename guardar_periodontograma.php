<?php
header('Content-Type: application/json');
require_once 'conexion.php';

// Verificar que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Verificar que se hayan enviado los datos necesarios
if (!isset($_POST['id_paciente']) || !isset($_FILES['periodontogram_file'])) {
    echo json_encode(['success' => false, 'message' => 'Faltan datos requeridos']);
    exit;
}

$id_paciente = intval($_POST['id_paciente']);
$archivo = $_FILES['periodontogram_file'];

// Validar que el paciente exista
$stmt = $conn->prepare("SELECT id_paciente, nombre_paciente, apellido_paciente FROM pacientes WHERE id_paciente = ?");
$stmt->bind_param("i", $id_paciente);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'El paciente no existe']);
    exit;
}

$paciente = $result->fetch_assoc();
$stmt->close();

// Validar el archivo
if ($archivo['error'] !== UPLOAD_ERR_OK) {
    $error_messages = [
        UPLOAD_ERR_INI_SIZE => 'El archivo es demasiado grande (límite del servidor)',
        UPLOAD_ERR_FORM_SIZE => 'El archivo es demasiado grande (límite del formulario)',
        UPLOAD_ERR_PARTIAL => 'El archivo se subió parcialmente',
        UPLOAD_ERR_NO_FILE => 'No se subió ningún archivo',
        UPLOAD_ERR_NO_TMP_DIR => 'Falta la carpeta temporal',
        UPLOAD_ERR_CANT_WRITE => 'Error al escribir el archivo en el disco',
        UPLOAD_ERR_EXTENSION => 'Extensión de archivo no permitida'
    ];
    
    $mensaje = isset($error_messages[$archivo['error']]) 
                ? $error_messages[$archivo['error']] 
                : 'Error desconocido al subir el archivo';
    
    echo json_encode(['success' => false, 'message' => $mensaje]);
    exit;
}

// Validar que sea un archivo PDF
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime_type = finfo_file($finfo, $archivo['tmp_name']);
finfo_close($finfo);

if ($mime_type !== 'application/pdf') {
    echo json_encode(['success' => false, 'message' => 'Solo se permiten archivos PDF']);
    exit;
}

// Validar extensión del archivo
$extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
if ($extension !== 'pdf') {
    echo json_encode(['success' => false, 'message' => 'Solo se permiten archivos con extensión .pdf']);
    exit;
}

// Validar tamaño del archivo (máximo 10MB)
$max_size = 10 * 1024 * 1024; // 10MB en bytes
if ($archivo['size'] > $max_size) {
    echo json_encode(['success' => false, 'message' => 'El archivo no debe superar los 10MB']);
    exit;
}

try {
    // Crear directorio si no existe
    $upload_dir = 'uploads/periodontogramas/';
    if (!file_exists($upload_dir)) {
        if (!mkdir($upload_dir, 0755, true)) {
            throw new Exception('No se pudo crear el directorio de subida');
        }
    }
    
    // Generar nombre único para el archivo
    $fecha_actual = date('Y-m-d_H-i-s');
    $nombre_sanitizado = preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($archivo['name'], PATHINFO_FILENAME));
    $nombre_archivo = "periodontograma_{$id_paciente}_{$fecha_actual}_{$nombre_sanitizado}.pdf";
    $ruta_archivo = $upload_dir . $nombre_archivo;
    
    // Verificar que el archivo no exista ya
    $contador = 1;
    $nombre_base = "periodontograma_{$id_paciente}_{$fecha_actual}_{$nombre_sanitizado}";
    while (file_exists($ruta_archivo)) {
        $nombre_archivo = $nombre_base . "_{$contador}.pdf";
        $ruta_archivo = $upload_dir . $nombre_archivo;
        $contador++;
    }
    
    // Mover el archivo subido
    if (!move_uploaded_file($archivo['tmp_name'], $ruta_archivo)) {
        throw new Exception('Error al mover el archivo subido');
    }
    
    // Insertar registro en la base de datos
    $stmt = $conn->prepare("INSERT INTO periodontogramas (id_paciente, nombre_archivo, ruta_archivo, tamaño_archivo, fecha_subida) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("issi", $id_paciente, $archivo['name'], $ruta_archivo, $archivo['size']);
    
    if (!$stmt->execute()) {
        // Si falla la inserción, eliminar el archivo subido
        if (file_exists($ruta_archivo)) {
            unlink($ruta_archivo);
        }
        throw new Exception('Error al guardar en la base de datos: ' . $stmt->error);
    }
    
    $periodontograma_id = $conn->insert_id;
    $stmt->close();
    
    // Respuesta exitosa
    echo json_encode([
        'success' => true, 
        'message' => 'Periodontograma guardado exitosamente',
        'data' => [
            'id' => $periodontograma_id,
            'paciente' => $paciente['nombre_paciente'] . ' ' . $paciente['apellido_paciente'],
            'nombre_archivo' => $archivo['name'],
            'tamaño' => $archivo['size'],
            'fecha_subida' => date('Y-m-d H:i:s')
        ]
    ]);
    
} catch (Exception $e) {
    // Si hay error, eliminar archivo si existe
    if (isset($ruta_archivo) && file_exists($ruta_archivo)) {
        unlink($ruta_archivo);
    }
    
    echo json_encode([
        'success' => false, 
        'message' => 'Error al guardar el periodontograma: ' . $e->getMessage()
    ]);
}

$conn->close();
?>