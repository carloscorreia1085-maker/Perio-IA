<?php
// VERSIÓN ULTRA SIMPLIFICADA PARA DEBUG
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

// Log function
function logDebug($message) {
    $logFile = __DIR__ . '/chatbot_simple_debug.log';
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - " . $message . "\n", FILE_APPEND);
}

logDebug("=== INICIO ===");

try {
    // 1. Verificar conexión
    logDebug("Incluyendo conexion.php");
    include "conexion.php";
    
    if (!$conn || $conn->connect_error) {
        logDebug("ERROR: No hay conexión a BD");
        echo json_encode(['success' => false, 'message' => 'Error de conexión a BD']);
        exit;
    }
    logDebug("Conexión a BD OK");
    
    // 2. Verificar método POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        logDebug("Método no es POST");
        echo json_encode(['success' => false, 'message' => 'Método no permitido']);
        exit;
    }
    logDebug("Método POST OK");
    
    // 3. Obtener pregunta
    $input = json_decode(file_get_contents('php://input'), true);
    $question = trim($input['question'] ?? '');
    logDebug("Pregunta recibida: " . $question);
    
    if (empty($question)) {
        logDebug("Pregunta vacía");
        echo json_encode(['success' => false, 'message' => 'Pregunta vacía']);
        exit;
    }
    
    // 4. Consultar Gemini de forma SIMPLE
    logDebug("Preparando consulta a Gemini");
    
    $geminiApiKey = "AIzaSyBAjyHqeDNLrIoSues0rLZZnv9az6FIv1g";
    $geminiApiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . $geminiApiKey;
    
    // Obtener info básica de BD
    $totalPacientes = 0;
    $result = $conn->query("SELECT COUNT(*) as total FROM paciente");
    if ($result) {
        $totalPacientes = $result->fetch_assoc()['total'];
    }
    logDebug("Total pacientes: " . $totalPacientes);
    
    $prompt = "Tienes acceso a una base de datos con $totalPacientes pacientes.\n\n";
    $prompt .= "Pregunta: $question\n\n";
    $prompt .= "Responde de forma breve y profesional.";
    
    logDebug("Prompt preparado");
    
    $requestBody = [
        'contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]]
    ];
    
    logDebug("Iniciando cURL");
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $geminiApiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestBody));
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $geminiResponse = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    logDebug("HTTP Code: " . $httpCode);
    logDebug("cURL Error: " . ($curlError ?: 'ninguno'));
    logDebug("Response length: " . strlen($geminiResponse));
    
    if ($curlError) {
        logDebug("ERROR cURL: " . $curlError);
        echo json_encode(['success' => false, 'message' => 'Error de conexión con IA: ' . $curlError]);
        exit;
    }
    
    if ($httpCode !== 200) {
        logDebug("ERROR HTTP: " . $httpCode);
        logDebug("Response: " . substr($geminiResponse, 0, 500));
        echo json_encode(['success' => false, 'message' => 'Error HTTP ' . $httpCode]);
        exit;
    }
    
    $geminiData = json_decode($geminiResponse, true);
    
    if (!$geminiData) {
        logDebug("ERROR: No se pudo decodificar JSON");
        echo json_encode(['success' => false, 'message' => 'Error al decodificar respuesta']);
        exit;
    }
    
    if (!isset($geminiData['candidates'][0]['content']['parts'][0]['text'])) {
        logDebug("ERROR: Estructura de respuesta inesperada");
        logDebug("Datos: " . print_r($geminiData, true));
        echo json_encode(['success' => false, 'message' => 'Respuesta inesperada de IA']);
        exit;
    }
    
    $responseText = $geminiData['candidates'][0]['content']['parts'][0]['text'];
    logDebug("Respuesta obtenida: " . substr($responseText, 0, 100));
    
    // Convertir markdown básico
    $responseText = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $responseText);
    $responseText = nl2br($responseText);
    
    logDebug("Enviando respuesta exitosa");
    
    echo json_encode([
        'success' => true,
        'response' => $responseText
    ]);
    
    logDebug("=== FIN EXITOSO ===");
    
} catch (Exception $e) {
    logDebug("EXCEPCIÓN: " . $e->getMessage());
    logDebug("Stack: " . $e->getTraceAsString());
    
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
