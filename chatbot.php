<?php
header('Content-Type: application/json; charset=utf-8');
include "conexion.php";

// ─────────────────────────────────────────────
// 1. CONFIGURACIÓN Y CONEXIÓN
// ─────────────────────────────────────────────

$geminiApiKey = "AIzaSyBb1n8HnUrnUR7k1AEfEX0e-NdR3GrpUuI"; // Tu API Key VERDE
$geminiApiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $geminiApiKey;

$systemInstruction = "Eres un asistente dental experto. 
TU OBJETIVO PRINCIPAL: Identificar la intención del usuario.
1. PACIENTE REGISTRADO (Detectado en BD):
   - Si piden datos/ficha: Confirma y muestra.
   - Si piden TRATAMIENTO para una persona real (nombre detectado): RECHAZA educadamente. Di que por políticas de seguridad y sesgos no puedes recetar a pacientes específicos de la base de datos sin evaluación presencial.
2. CASOS HIPOTÉTICOS / ASESORÍA GENERAL:
   - Si el usuario plantea un caso clínico anónimo (ej. 'paciente de 45 años, estadio 3...'): SÍ responde con recomendaciones clínicas, guías y base científica.
   - Preguntas generales ('qué es periodontitis'): Responde con información educativa.

TONO: Profesional, cálido, empático. Usa emojis: 🦷 📋 🩺.";

if (!$conn || $conn->connect_error) {
    echo json_encode(['success' => false, 'message' => '❌ Error de conexión a Base de Datos']);
    exit;
}
$conn->set_charset("utf8mb4");

// ─────────────────────────────────────────────
// 2. FUNCIONES DE BASE DE DATOS
// ─────────────────────────────────────────────

function findPatient($conn, $identifier) {
    if (empty($identifier)) return null;
    $identifier = trim($identifier);

    // Búsqueda por Cédula
    if (is_numeric($identifier)) {
        $stmt = $conn->prepare("SELECT * FROM paciente WHERE cedula_paciente = ? LIMIT 1");
        $stmt->bind_param("s", $identifier);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Búsqueda por Nombre (Full Text)
    // Intentamos buscar coincidencia amplia
    $terms = explode(' ', $identifier);
    $conds = [];
    $params = [];
    $types = "";
    
    foreach ($terms as $term) {
        if (strlen($term) > 2) { 
            $conds[] = "CONCAT(nombre_paciente, ' ', apellido_paciente) LIKE ?";
            $params[] = "%$term%";
            $types .= "s";
        }
    }
    
    if (empty($conds)) return null;

    // Primero intentamos que coincidan TODOS los términos (AND)
    $sql = "SELECT * FROM paciente WHERE " . implode(' AND ', $conds) . " LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    
    if ($res) return $res;

    // Si no, intentamos que coincida ALGUNO (OR) para ser más flexibles
    $sql = "SELECT * FROM paciente WHERE " . implode(' OR ', $conds) . " LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function calcularEdad($fecha_nacimiento) {
    if (empty($fecha_nacimiento)) return 'N/A';
    try {
        $nac = new DateTime($fecha_nacimiento);
        $hoy = new DateTime();
        return $hoy->diff($nac)->y . " años";
    } catch (Exception $e) { return 'N/A'; }
}

// ─────────────────────────────────────────────
// 3. GENERADOR DE TARJETA (VISUAL)
// ─────────────────────────────────────────────

function generatePatientCard($patient) {
    // Foto
    $fotoHtml = '<div class="pmc-avatar-initials">' . strtoupper(substr($patient['nombre_paciente'], 0, 1) . substr($patient['apellido_paciente'], 0, 1)) . '</div>';
    if (!empty($patient['fotografia_paciente'])) {
        $imgData = $patient['fotografia_paciente'];
        if (strpos($imgData, 'data:image') === false) {
             $imgData = 'data:image/jpeg;base64,' . base64_encode($imgData);
        }
        $fotoHtml = '<img src="' . $imgData . '" alt="Foto" class="pmc-photo-real">';
    }

    // Datos
    $nombre     = htmlspecialchars($patient['nombre_paciente']);
    $apellido   = htmlspecialchars($patient['apellido_paciente']);
    $cedula     = htmlspecialchars($patient['cedula_paciente']);
    $edad       = calcularEdad($patient['fecha_nacimiento']);
    $fechaNac   = date('d/m/Y', strtotime($patient['fecha_nacimiento']));
    $genero     = htmlspecialchars($patient['genero']);
    $telefono   = htmlspecialchars($patient['telefono_paciente'] ?? 'No registrado');
    $email      = htmlspecialchars($patient['correo_paciente'] ?? 'No registrado');
    $diabetes   = htmlspecialchars($patient['diabetes_paciente'] ?? 'No registrado');
    $fumador    = htmlspecialchars($patient['fumador_paciente'] ?? 'No registrado');
    $alergias   = htmlspecialchars($patient['alergias_paciente'] ?? 'Ninguna');
    $pdfLink    = "generar_pdf_paciente.php?id_paciente=" . $patient['id_paciente'];

    return <<<HTML
    <div class="patient-full-card">
        <div class="pfc-header">
            <div class="pfc-photo-container">{$fotoHtml}</div>
            <h3 class="pfc-title">{$nombre} {$apellido}</h3>
            <span class="pfc-subtitle">Expediente Clínico</span>
        </div>
        
        <div class="pfc-body">
            <div class="pfc-section-title">👤 Datos Personales</div>
            <div class="pfc-row"><span class="pfc-label">Cédula:</span><span class="pfc-value">{$cedula}</span></div>
            <div class="pfc-row"><span class="pfc-label">Edad:</span><span class="pfc-value">{$edad} ({$fechaNac})</span></div>
            <div class="pfc-row"><span class="pfc-label">Género:</span><span class="pfc-value">{$genero}</span></div>
            
            <div class="pfc-divider"></div>
            <div class="pfc-section-title">📞 Contacto</div>
            <div class="pfc-row"><span class="pfc-label">Teléfono:</span><span class="pfc-value">{$telefono}</span></div>
            <div class="pfc-row"><span class="pfc-label">Email:</span><span class="pfc-value email-text">{$email}</span></div>
            
            <div class="pfc-divider"></div>
            <div class="pfc-section-title">🩺 Historial Médico</div>
            <div class="pfc-row"><span class="pfc-label">🩸 Diabetes:</span><span class="pfc-value">{$diabetes}</span></div>
            <div class="pfc-row"><span class="pfc-label">🚬 Fumador:</span><span class="pfc-value">{$fumador}</span></div>
            <div class="pfc-row"><span class="pfc-label">⚠️ Alergias:</span><span class="pfc-value alert-text">{$alergias}</span></div>
        </div>

        <a href="{$pdfLink}" target="_blank" class="pfc-btn-pdf">
            <i class="fas fa-file-pdf"></i> Descargar Expediente Completo
        </a>
    </div>
    HTML;
}

// ─────────────────────────────────────────────
// 4. ESTILOS CSS
// ─────────────────────────────────────────────

function getStyles() {
    return <<<'CSS'
    <style>
    .patient-full-card {
        background: #fff; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden; margin: 25px auto; max-width: 400px; border: 1px solid #ebf1f6;
        font-family: 'Segoe UI', sans-serif;
    }
    .pfc-header {
        background: linear-gradient(135deg, #2c3e50, #3498db); padding: 25px 20px; text-align: center; color: white;
    }
    .pfc-photo-container {
        width: 110px; height: 110px; margin: 0 auto 12px; border-radius: 50%;
        border: 4px solid rgba(255,255,255,0.25); background: #fff; overflow: hidden;
        display: flex; align-items: center; justify-content: center;
    }
    .pmc-photo-real { width: 100%; height: 100%; object-fit: cover; }
    .pmc-avatar-initials { font-size: 2.5em; font-weight: bold; color: #ccc; }
    .pfc-title { margin: 0; font-size: 1.4em; font-weight: 700; letter-spacing: 0.5px; }
    .pfc-subtitle { font-size: 0.9em; opacity: 0.85; font-weight: 300; }
    
    .pfc-body { padding: 20px 25px; }
    .pfc-section-title {
        color: #3498db; font-size: 0.85rem; font-weight: 800; text-transform: uppercase;
        letter-spacing: 1px; margin: 15px 0 10px; display: flex; align-items: center; gap: 8px;
    }
    .pfc-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 8px 0; border-bottom: 1px dashed #f0f2f5;
    }
    .pfc-row:last-child { border-bottom: none; }
    .pfc-label { font-weight: 600; color: #7f8c8d; font-size: 0.9em; }
    .pfc-value { font-weight: 500; color: #2c3e50; font-size: 0.95em; text-align: right; }
    .email-text { font-size: 0.85em; }
    .alert-text { color: #e74c3c; font-weight: 700; }
    .pfc-divider { height: 1px; background-color: #e1e8ed; margin: 15px 0; }
    
    .pfc-btn-pdf {
        display: block; background: #e74c3c; color: white !important;
        text-align: center; text-decoration: none !important; padding: 16px;
        font-weight: 700; text-transform: uppercase; font-size: 0.95em;
        transition: all 0.3s;
    }
    .pfc-btn-pdf:hover { background: #c0392b; letter-spacing: 1px; }
    </style>
    CSS;
}

// ─────────────────────────────────────────────
// 5. LÓGICA PRINCIPAL
// ─────────────────────────────────────────────

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $question = trim($input['question'] ?? '');
    
    if (empty($question)) {
        echo json_encode(['success' => false, 'message' => '⚠️ Escribe una pregunta']);
        exit;
    }

    // 1. ANÁLISIS DE INTENCIÓN BÁSICO (Regex)
    $intent = 'general';
    $patient_id = null;
    $patient_data = null;
    $context = "";

    // Detectar si intenta pedir TRATAMIENTO ESPECÍFICO
    $is_treatment = preg_match('/\b(tratamiento|receta|prescripci|medicamento|curar|procedimiento)\b/i', $question);

    // Detectar si el usuario PIDE explícitamente ver (ficha, datos, etc.)
    $wants_info = preg_match('/\b(ficha|expediente|historia|datos|informacion|info|ver|mostrar|dame|buscame|quien es|cedula|telefono|email|correo|edad|diabetes|fumador|alergias)\b/i', $question);

    // Intentar buscar paciente por Nombres/Cédula en la pregunta
    // Ignoramos palabras comunes para evitar falsos positivos
    $clean_q = preg_replace('/\b(hola|buenos|dias|tarde|noches|informacion|info|datos|paciente|quiero|ver|dame|buscame|el|la|los|las|un|una|de|del|para|por|favor|tratamiento|receta|tengo|caso|clinico|periodontitis|gingivitis|anos|edad|estadio|grado)\b/i', '', $question);
    $clean_q = trim($clean_q);
    
    if (strlen($clean_q) > 2) {
        $patient_data = findPatient($conn, $clean_q);
        
        if ($patient_data) {
            // -- CASO: SE ENCONTRÓ PACIENTE REAL EN BD --
            
            if ($is_treatment) {
                // El usuario pide tratamiento + Nombre de paciente real = BLOQUEAR
                $intent = 'blocked_treatment';
            } elseif ($wants_info) {
                // Usuario pide ver información + Nombre = MOSTRAR TARJETA
                $intent = 'patient_info';
            } else {
                // Mencionó nombre pero no pide nadas específico -> Chat general
                // (Podemos pasarle el nombre por si acaso, pero sin bloquear ni tarjeta)
                $intent = 'general';
            }
        }
    }
    
    // 2. CONSTRUIR CONTEXTO PARA GEMINI
    if ($patient_data) {
        if ($intent === 'patient_info') {
             $context = "CONTEXTO: El usuario pregunta datos del paciente registrado '{$patient_data['nombre_paciente']} {$patient_data['apellido_paciente']}'. Muestra de tarjeta activa.";
        } elseif ($intent === 'blocked_treatment') {
             $context = "ALERTA DE SEGURIDAD: El usuario está pidiendo tratamiento para el paciente REAL registrado '{$patient_data['nombre_paciente']} {$patient_data['apellido_paciente']}'. DEBES RECHAZAR dar instrucciones específicas y sugerir consulta presencial.";
        }
    }
    // SI NO HAY PACIENTE ($patient_data es null), Gemini tratará esto como una pregunta general o caso hipotético.
    
    $prompt = $context . "\n\nUSUARIO: " . $question;

    // 3. CONSULTAR GEMINI
    $body = [
        'contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]],
        'system_instruction' => ['parts' => [['text' => $systemInstruction]]],
        'generationConfig' => ['temperature' => 0.4]
    ];

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $geminiApiUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
        CURLOPT_POSTFIELDS => json_encode($body)
    ]);
    $responseGemini = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $reply = "Lo siento, hubo un error de conexión.";
    if ($httpCode === 200 && $responseGemini) {
        $data = json_decode($responseGemini, true);
        $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Sin respuesta.';
    }

    // 4. ARMAR RESPUESTA FINAL
    $finalHtml = nl2br(preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $reply));
    
    // --> AQUÍ ESTÁ LA CLAVE: SI ENCONTRAMOS PACIENTE, PEGAMOS LA TARJETA <--
    if ($intent === 'patient_info' && $patient_data) {
        $finalHtml .= generatePatientCard($patient_data);
    }
    
    $finalHtml .= getStyles();

    echo json_encode(['success' => true, 'response' => $finalHtml]);
    exit;
}
?>
