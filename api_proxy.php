<?php
// ============================================
// Archivo: api_proxy.php
// Coloca este archivo en la raíz de tu proyecto
// ============================================

// Habilitar reporte de errores para debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Manejar preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Content-Type: application/json');
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit();
}

try {
    // URL de tu API de ngrok (CAMBIAR AQUÍ)
 $API_URL = 'https://20c1de52a399.ngrok-free.app/predict';
    
    // Log para debug
    error_log("=== API PROXY DEBUG ===");
    error_log("FILES recibidos: " . print_r($_FILES, true));
    
    // Verificar que se recibió un archivo
    if (!isset($_FILES['file'])) {
        throw new Exception('No se recibió ningún archivo. FILES: ' . json_encode($_FILES));
    }
    
    if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE => 'El archivo excede upload_max_filesize',
            UPLOAD_ERR_FORM_SIZE => 'El archivo excede MAX_FILE_SIZE',
            UPLOAD_ERR_PARTIAL => 'El archivo se subió parcialmente',
            UPLOAD_ERR_NO_FILE => 'No se subió ningún archivo',
            UPLOAD_ERR_NO_TMP_DIR => 'Falta carpeta temporal',
            UPLOAD_ERR_CANT_WRITE => 'Error al escribir en disco',
            UPLOAD_ERR_EXTENSION => 'Extensión de PHP detuvo la subida'
        ];
        $errorCode = $_FILES['file']['error'];
        $errorMsg = isset($errorMessages[$errorCode]) ? $errorMessages[$errorCode] : "Error desconocido: $errorCode";
        throw new Exception($errorMsg);
    }
    
    $file = $_FILES['file'];
    error_log("Archivo temporal: " . $file['tmp_name']);
    error_log("Tipo MIME: " . $file['type']);
    error_log("Tamaño: " . $file['size']);
    
    // Verificar que el archivo temporal existe
    if (!file_exists($file['tmp_name'])) {
        throw new Exception('El archivo temporal no existe');
    }
    
    // Crear el archivo temporal para cURL
    if (class_exists('CURLFile')) {
        $cfile = new CURLFile($file['tmp_name'], $file['type'], $file['name']);
    } else {
        // Fallback para versiones antiguas de PHP
        $cfile = '@' . $file['tmp_name'];
    }
    
    // Preparar datos para enviar
    $postData = ['file' => $cfile];
    
    error_log("Enviando a: $API_URL");
    
    // Inicializar cURL
    $ch = curl_init();
    
    curl_setopt_array($ch, [
        CURLOPT_URL => $API_URL,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $postData,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 120, // Aumentado a 2 minutos
        CURLOPT_HTTPHEADER => [
            'ngrok-skip-browser-warning: true'
        ],
        CURLOPT_SSL_VERIFYPEER => false, // Para desarrollo
        CURLOPT_SSL_VERIFYHOST => false  // Para desarrollo
    ]);
    
    // Ejecutar petición
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    
    error_log("HTTP Code: $httpCode");
    error_log("Content-Type: $contentType");
    error_log("Tamaño respuesta: " . strlen($response));
    
    if (curl_errno($ch)) {
        $curlError = curl_error($ch);
        error_log("Error cURL: $curlError");
        curl_close($ch);
        throw new Exception('Error de conexión con IA: ' . $curlError);
    }
    
    curl_close($ch);
    
    // Verificar respuesta
    if ($httpCode !== 200) {
        error_log("Respuesta no 200: " . substr($response, 0, 500));
        throw new Exception("Error del servidor de IA: HTTP $httpCode - " . substr($response, 0, 200));
    }
    
    // Si es una imagen, devolverla directamente
    if ($contentType && strpos($contentType, 'image') !== false) {
        header('Content-Type: ' . $contentType);
        header('Content-Length: ' . strlen($response));
        echo $response;
        error_log("✅ Imagen enviada correctamente");
    } else {
        error_log("❌ Respuesta no es imagen: " . substr($response, 0, 200));
        throw new Exception('La respuesta no es una imagen válida. Content-Type: ' . $contentType);
    }
    
} catch (Exception $e) {
    error_log("❌ Exception: " . $e->getMessage());
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'error' => $e->getMessage(),
        'file' => 'api_proxy.php',
        'line' => $e->getLine()
    ]);
}
?>