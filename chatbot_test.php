<?php
// Script de prueba simple para identificar el problema
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/chatbot_debug.log');

header('Content-Type: application/json');
include "conexion.php";

// Verificar conexión
if (!$conn || $conn->connect_error) {
    echo json_encode([
        'success' => false,
        'message' => 'Error de conexión a BD',
        'error' => $conn ? $conn->connect_error : 'No conn'
    ]);
    exit;
}

// Probar función analyzeUserIntent
function testAnalyzeUserIntent($question) {
    $question_lower = mb_strtolower($question, 'UTF-8');
    
    $intent = [
        'type' => 'general',
        'data_needed' => [],
        'patient_identifier' => null,
        'show_radiographies' => false,
        'scope' => 'minimal'
    ];
    
    // Detectar cédula
    if (preg_match('/\b(\d{6,20})\b/', $question, $matches)) {
        $intent['patient_identifier'] = $matches[1];
        $intent['type'] = 'specific_patient';
    }
    
    return $intent;
}

// Probar función getSpecificDatabaseInfo
function testGetSpecificDatabaseInfo($conn, $intent) {
    try {
        $databaseInfo = "RESUMEN DEL SISTEMA:\n\n";
        
        $totalPatientsResult = $conn->query("SELECT COUNT(*) as total FROM paciente");
        if (!$totalPatientsResult) {
            throw new Exception("Error en query: " . $conn->error);
        }
        
        $totalPatients = $totalPatientsResult->fetch_assoc()['total'];
        $databaseInfo .= "- Total de pacientes registrados: $totalPatients\n";
        
        return $databaseInfo;
    } catch (Exception $e) {
        error_log("Error en testGetSpecificDatabaseInfo: " . $e->getMessage());
        throw $e;
    }
}

// Probar consulta a Gemini
function testGemini($pregunta, $conn) {
    try {
        $geminiApiKey = "AIzaSyBAjyHqeDNLrIoSues0rLZZnv9az6FIv1g";
        $geminiApiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . $geminiApiKey;
        
        $intent = testAnalyzeUserIntent($pregunta);
        error_log("Intent: " . print_r($intent, true));
        
        $databaseInfo = testGetSpecificDatabaseInfo($conn, $intent);
        error_log("Database info: " . $databaseInfo);
        
        $prompt = $databaseInfo . "\n\nPREGUNTA: " . $pregunta . "\n\nResponde de forma breve.";
        
        $requestBody = [
            'contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]]
        ];
        
        error_log("Request body: " . json_encode($requestBody));
        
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
        
        error_log("HTTP Code: " . $httpCode);
        error_log("cURL Error: " . $curlError);
        error_log("Response: " . substr($geminiResponse, 0, 500));
        
        if ($curlError) {
            throw new Exception("cURL Error: " . $curlError);
        }
        
        if ($httpCode !== 200) {
            throw new Exception("HTTP Error: " . $httpCode . " - " . $geminiResponse);
        }
        
        $geminiData = json_decode($geminiResponse, true);
        
        if (!$geminiData) {
            throw new Exception("Error decodificando JSON");
        }
        
        if (isset($geminiData['candidates'][0]['content']['parts'][0]['text'])) {
            return [
                'text' => $geminiData['candidates'][0]['content']['parts'][0]['text'],
                'intent' => $intent
            ];
        } else {
            throw new Exception("Estructura de respuesta inesperada: " . print_r($geminiData, true));
        }
        
    } catch (Exception $e) {
        error_log("Exception en testGemini: " . $e->getMessage());
        throw $e;
    }
}

// Procesar petición
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        $question = trim($input['question'] ?? '');
        
        error_log("=== NUEVA CONSULTA ===");
        error_log("Pregunta: " . $question);
        
        if (empty($question)) {
            echo json_encode(['success' => false, 'message' => 'Pregunta vacía']);
            exit;
        }
        
        $result = testGemini($question, $conn);
        
        error_log("Resultado exitoso");
        
        echo json_encode([
            'success' => true,
            'response' => $result['text'],
            'debug' => [
                'intent' => $result['intent']
            ]
        ]);
        
    } catch (Exception $e) {
        error_log("ERROR CAPTURADO: " . $e->getMessage());
        error_log("Stack trace: " . $e->getTraceAsString());
        
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Método no permitido']);
?>
