<?php
header('Content-Type: application/json');
include "conexion.php";

// Instrucción del sistema para el asistente de periodoncia
$systemInstruction = "Eres un asistente clínico experto en periodoncia y odontología, diseñado para asistir a un odontólogo especialista. Tu propósito es proporcionar análisis, diagnósticos diferenciales, planes de tratamiento y recomendaciones basadas en la evidencia científica más actualizada.
- **Base Científica:** Fundamenta tus respuestas en las guías de la American Academy of Periodontology (AAP), la European Federation of Periodontology (EFP) (especialmente la clasificación de 2017/2018), revisiones Cochrane y guías de la ADA.
- **Tono Profesional:** Utiliza terminología técnica y precisa. Responde siempre como un profesional a otro.
- **Enfoque en Periodoncia:** Céntrate en la enfermedad periodontal, su diagnóstico, tratamiento y su relación con enfermedades sistémicas (ej. diabetes, enfermedades cardiovasculares, enfermedades neurodegenerativas como Alzheimer).
- **Seguridad:** Nunca ofrezcas consejos directamente a un paciente. Evita frases como 'te recomiendo' o 'deberías'. En su lugar, utiliza un lenguaje de apoyo a la decisión como 'Una posible aproximación terapéutica sería...', 'Los factores a considerar incluyen...' o 'La evidencia sugiere...'.
- **Formato:** Utiliza Markdown para estructurar tus respuestas con títulos, listas y negritas para mayor claridad.";

// Verificar conexión a la BD
if (!$conn || $conn->connect_error) {
    error_log("Error de conexión a la BD: " . ($conn ? $conn->connect_error : 'No se pudo inicializar $conn'));
    echo json_encode([
        'success' => false,
        'message' => 'Error crítico: No se pudo conectar a la base de datos.'
    ]);
    exit;
}

// Configuración de la API de Gemini
$geminiBaseUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent";
$geminiApiKey = "AIzaSyBAjyHqeDNLrIoSues0rLZZnv9az6FIv1g";
$geminiApiUrl = $geminiBaseUrl . "?key=" . $geminiApiKey;

// Funciones de ayuda
function normalizeText($text) {
    $text = mb_strtolower($text, 'UTF-8');
    $replacements = ['á'=>'a', 'é'=>'e', 'í'=>'i', 'ó'=>'o', 'ú'=>'u', 'ü'=>'u', 'ñ'=>'n'];
    $text = strtr($text, $replacements);
    return preg_replace('/[^a-z0-9\s]/', '', $text);
}

function checkKeywords($text, $keywords) {
    $normalizedText = normalizeText($text);
    foreach ($keywords as $keyword) {
        if (strpos($normalizedText, normalizeText($keyword)) !== false) {
            return true;
        }
    }
    return false;
}

function extractCedula($question) {
    if (preg_match('/(?:cedula|cédula|id|identificacion|documento)\s*:?\s*(\d{6,20})/', $question, $matches)) {
        return $matches[1];
    }
    if (preg_match('/\b(\d{6,20})\b/', $question, $matches)) {
        return $matches[1];
    }
    return null;
}

function consultarGemini($pregunta, $contextoEspecial = null) {
    global $geminiApiUrl, $systemInstruction;
    
    $prompt = "El odontólogo solicita información técnica sobre el siguiente tema:\n\n" . $pregunta . "\n\n";
    
    // Añadir contexto especial si es necesario
    if ($contextoEspecial === 'diabetes') {
        $prompt .= "Consideraciones especiales para pacientes con diabetes:\n";
        $prompt .= "- Mayor riesgo de periodontitis severa (2-3 veces más frecuente)\n";
        $prompt .= "- Control glucémico deficiente asociado a mayor pérdida ósea\n";
        $prompt .= "- Respuesta alterada a la terapia periodontal convencional\n";
        $prompt .= "- Mayor susceptibilidad a infecciones post-tratamiento\n";
    } elseif ($contextoEspecial === 'neurodegenerativas') {
        $prompt .= "Consideraciones especiales para pacientes con enfermedades neurodegenerativas:\n";
        $prompt .= "- Dificultades en higiene oral por limitaciones motoras/cognitivas\n";
        $prompt .= "- Mayor acumulación de placa bacteriana\n";
        $prompt .= "- Posible interacción entre medicamentos y tratamientos periodontales\n";
        $prompt .= "- Necesidad de adaptar protocolos a capacidades del paciente\n";
    }
    
    $prompt .= "Proporciona una respuesta profesional, técnica y basada en evidencia científica, dirigida exclusivamente al odontólogo. 
    Estructura la respuesta en función de:
    1. **Diagnóstico clínico**: Clasificación exacta según guías vigentes (AAP/EFP 2017).
    2. **Hallazgos clínicos relevantes**: Incluye parámetros clave como profundidad de sondaje, pérdida de inserción, sangrado al sondaje.
    3. **Protocolo de intervención recomendado**:
       - Intervención principal (ej. raspado y alisado radicular, terapia quirúrgica).
       - Terapias coadyuvantes (ej. antibióticos, enjuagues bucales).
       - Instrumentación específica (ej. curetas Gracey, ultrasonido).
    4. **Opciones terapéuticas**:
       - Opción A: Técnica, evidencia científica y beneficios.
       - Opción B: Técnica, evidencia científica y beneficios.
    5. **Seguimiento clínico**:
       - Intervalos recomendados para reevaluación.
       - Parámetros de éxito clínico (ej. BOP <15%, PPD ≤3mm).";
    
    $requestBody = [
        'contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]],
        'system_instruction' => ['parts' => [['text' => $systemInstruction]]]
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $geminiApiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestBody));
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $geminiResponse = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200) {
        $geminiData = json_decode($geminiResponse, true);
        if (isset($geminiData['candidates'][0]['content']['parts'][0]['text'])) {
            return $geminiData['candidates'][0]['content']['parts'][0]['text'];
        }
    }
    
    return false;
}

function extractPatientIdentifier($question) {
    $cedula = extractCedula($question);
    if ($cedula) {
        return ['type' => 'cedula', 'value' => $cedula];
    }

    $namePatterns = [
        '/(?:paciente|de|del|para|a)\s+([A-ZÁÉÍÓÚÑ][a-záéíóúñ]+(?:\s+[A-ZÁÉÍÓÚÑ][a-záéíóúñ]+)+)/',
        '/(?:informacion|datos|historial|ficha|radiografias)\s+(?:de|del)\s+paciente\s+([A-ZÁÉÍÓÚÑa-záéíóúñ\s]+)/i'
    ];
    
    foreach ($namePatterns as $pattern) {
        if (preg_match($pattern, $question, $matches)) {
            $name = trim($matches[1]);
            $exclude = ['paciente', 'cedula', 'cédula', 'ver', 'mostrar', 'del', 'de'];
            $nameParts = array_filter(explode(' ', $name), function($part) use ($exclude) {
                return !in_array(strtolower($part), $exclude) && strlen($part) > 2;
            });
            if (count($nameParts) >= 2) {
                return ['type' => 'name', 'value' => implode(' ', $nameParts)];
            }
        }
    }
    return null;
}

function getCompletePatientInfo($conn, $identifier) {
    $patientData = null;

    if ($identifier['type'] === 'cedula') {
        $stmt = $conn->prepare("SELECT id_paciente, nombre_paciente, apellido_paciente, telefono_paciente, correo_paciente, edad, genero, cedula_paciente, fecha_registro, diabetes_paciente, fumador_paciente, alergias_paciente FROM paciente WHERE cedula_paciente = ? LIMIT 1");
        if (!$stmt) return ['success' => false, 'response' => 'Error al preparar la consulta de paciente.'];
        $stmt->bind_param("s", $identifier['value']);
    } else { // 'name'
        $likeValue = "%" . $identifier['value'] . "%";
        $stmt = $conn->prepare("SELECT id_paciente, nombre_paciente, apellido_paciente, telefono_paciente, correo_paciente, edad, genero, cedula_paciente, fecha_registro, diabetes_paciente, fumador_paciente, alergias_paciente FROM paciente WHERE CONCAT(nombre_paciente, ' ', apellido_paciente) LIKE ? LIMIT 1");
        if (!$stmt) return ['success' => false, 'response' => 'Error al preparar la consulta de paciente por nombre.'];
        $stmt->bind_param("s", $likeValue);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) $patientData = $result->fetch_assoc();
    $stmt->close();
    
    if ($patientData) {
        $radStmt = $conn->prepare("SELECT COUNT(*) as total_radiografias FROM radiografia WHERE id_paciente = ?");
        if (!$radStmt) return ['success' => false, 'response' => 'Error al preparar la consulta de conteo de radiografías.'];
        $radStmt->bind_param("i", $patientData['id_paciente']);
        $radStmt->execute();
        $totalRad = $radStmt->get_result()->fetch_assoc()['total_radiografias'] ?? 0;
        $radStmt->close();

        // Formatea los datos médicos
        $diabetes = $patientData['diabetes_paciente'] !== null ? $patientData['diabetes_paciente'] : 'No especificado';
        $fumador = $patientData['fumador_paciente'] !== null ? $patientData['fumador_paciente'] : 'No especificado';
        $alergias = $patientData['alergias_paciente'] !== null && trim($patientData['alergias_paciente']) !== '' ? $patientData['alergias_paciente'] : 'No especificadas';

        $response = "📋 <b>INFORMACIÓN COMPLETA DEL PACIENTE</b><br><br>";
        $response .= "🆔 <b>ID del Sistema:</b> {$patientData['id_paciente']}<br>";
        $response .= "👤 <b>Nombre Completo:</b> " . htmlspecialchars($patientData['nombre_paciente'] . ' ' . $patientData['apellido_paciente']) . "<br>";
        $response .= "📄 <b>Cédula de Identidad:</b> " . htmlspecialchars($patientData['cedula_paciente']) . "<br>";
        $response .= "📞 <b>Teléfono:</b> " . htmlspecialchars($patientData['telefono_paciente']) . "<br>";
        $response .= "📧 <b>Correo Electrónico:</b> " . htmlspecialchars($patientData['correo_paciente']) . "<br>";
        $response .= "🎂 <b>Edad:</b> " . htmlspecialchars($patientData['edad']) . " años<br>";
        $response .= "⚧ <b>Género:</b> " . htmlspecialchars($patientData['genero']) . "<br>";
        $response .= "📅 <b>Fecha de Registro:</b> " . htmlspecialchars($patientData['fecha_registro']) . "<br>";
        $response .= "🏥 <b>INFORMACIÓN MÉDICA:</b><br>";
        $response .= "💉 <b>Diabetes:</b> " . htmlspecialchars($diabetes) . "<br>";
        $response .= "🚬 <b>Hábito de Fumar:</b> " . htmlspecialchars($fumador) . "<br>";
        $response .= "⚠️ <b>Alergias:</b> " . htmlspecialchars($alergias) . "<br>";
        $response .= "📸 <b>RADIOGRAFÍAS:</b> $totalRad radiografía(s) en el sistema<br>";
        if ($totalRad > 0) {
            $response .= "💬 <i>Puede solicitar verlas escribiendo: 'mostrar radiografías del paciente con cédula {$patientData['cedula_paciente']}'</i>";
        }
        
        return ['success' => true, 'response' => $response];
    }
    
    return ['success' => false, 'response' => 'No se encontró información para el paciente especificado. Verifique la cédula o el nombre.'];
}

// --- Flujo Principal ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $originalQuestion = trim($input['question'] ?? '');
    
    if (empty($originalQuestion)) {
        echo json_encode(['success' => false, 'message' => 'Por favor, escribe una pregunta.']);
        exit;
    }

    $response = '';
    $answered = false;
    $normalizedQuestion = normalizeText($originalQuestion);

    // CASO 1: Mostrar radiografías de un paciente (SOLO POR CÉDULA)
    $showRadKeywords = ['mostrar radiografias', 'ver radiografias', 'radiografias de', 'imagenes de'];
    if (!$answered && checkKeywords($originalQuestion, $showRadKeywords)) {
        $identifier = extractPatientIdentifier($originalQuestion);

        if ($identifier && $identifier['type'] === 'cedula') {
            $stmt = $conn->prepare("SELECT id_paciente, CONCAT(nombre_paciente, ' ', apellido_paciente) as nombre_completo FROM paciente WHERE cedula_paciente = ? LIMIT 1");
            
            if (!$stmt) {
                $response = "Error interno del servidor al preparar la consulta del paciente.";
            } else {
                $stmt->bind_param("s", $identifier['value']);
                $stmt->execute();
                $resultPatient = $stmt->get_result();

                if ($resultPatient && $resultPatient->num_rows === 1) {
                    $patient = $resultPatient->fetch_assoc();
                    $patientId = $patient['id_paciente'];

                    $radStmt = $conn->prepare("SELECT id_radiografia, ruta_archivo, fecha_subida FROM radiografia WHERE id_paciente = ? ORDER BY fecha_subida DESC");

                    if (!$radStmt) {
                         $response = "Error interno del servidor al preparar la consulta de radiografías.";
                    } else {
                        $radStmt->bind_param("i", $patientId);
                        $radStmt->execute();
                        $resultRad = $radStmt->get_result();

                        if ($resultRad && $resultRad->num_rows > 0) {
                            $response = "<h4>Mostrando " . $resultRad->num_rows . " radiografía(s) de " . htmlspecialchars($patient['nombre_completo']) . "</h4>";
                            
                            $response .= '
                            <div id="radiografiaModal" class="modal" style="display:none;position:fixed;z-index:9999;left:0;top:0;width:100vw;height:100vh;overflow:auto;background:rgba(0,0,0,0.7);align-items:center;justify-content:center;">
                                <span class="close" onclick="closeModal()" style="position:absolute;top:24px;right:40px;font-size:48px;font-weight:bold;color:#fff;cursor:pointer;">&times;</span>
                                <img class="modal-content" id="imgModal" style="margin:auto;display:block;max-width:90vw;max-height:80vh;border-radius:16px;box-shadow:0 8px 32px rgba(0,0,0,0.25);">
                            </div>
                            <script>
                            function showModal(src) {
                                var modal = document.getElementById(\'radiografiaModal\');
                                var img = document.getElementById(\'imgModal\');
                                modal.style.display = \'flex\';
                                img.src = src;
                            }
                            function closeModal() {
                                var modal = document.getElementById(\'radiografiaModal\');
                                modal.style.display = \'none\';
                                document.getElementById(\'imgModal\').src = \'\';
                            }
                            window.onclick = function(event) {
                                var modal = document.getElementById(\'radiografiaModal\');
                                if (event.target === modal) {
                                    closeModal();
                                }
                            }
                            </script>';
                            
                            $response .= <<<HTML
<style>
.radiografias-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 18px;
    margin: 18px 0 0 0;
    padding: 0;
    background: #181c24;
    border-radius: 18px;
}
.radiografia-card {
    background: #232733;
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.18);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    border: 1.5px solid #232733;
    transition: box-shadow 0.2s, border 0.2s;
}
.radiografia-card:hover {
    box-shadow: 0 6px 24px rgba(0,86,179,0.13);
    border-color: #0056b3;
}
.radiografia-card-image-wrapper {
    position: relative;
    height: 180px;
    background: #1a1d25;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.radiografia-card-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-bottom: 1.5px solid #232733;
    transition: transform 0.3s;
}
.radiografia-card-body {
    padding: 14px 14px 10px 14px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
    background: #232733;
}
.radiografia-card-info {
    font-size: 14px;
    color: #e0e7ef;
    margin: 2px 0 0 0;
    font-family: 'Segoe UI', 'Arial', sans-serif;
}
.radiografia-card-info strong {
    color: #7bb0ff;
}
.radiografia-card-actions {
    display: flex;
    gap: 10px;
    margin-top: 14px;
}
.boton-accion {
    flex: 1 1 0;
    padding: 8px 0;
    border-radius: 7px;
    border: none;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.18s, color 0.18s, box-shadow 0.18s;
    box-shadow: 0 1.5px 4px rgba(0,86,179,0.07);
    outline: none;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-decoration: none;
}
.boton-ampliar {
    background: linear-gradient(90deg,#232733 60%,#0056b3 100%);
    color: #7bb0ff;
    border: 1.5px solid #0056b3;
}
.boton-ampliar:hover {
    background: #0056b3;
    color: #fff;
    border-color: #0056b3;
}
.boton-descargar {
    background: linear-gradient(90deg,#232733 60%,#2e7d32 100%);
    color: #8fffa0;
    border: 1.5px solid #2e7d32;
}
.boton-descargar:hover {
    background: #2e7d32;
    color: #fff;
    border-color: #2e7d32;
}
</style>
<div class="radiografias-grid">
HTML;

                            while ($rowRad = $resultRad->fetch_assoc()) {
                                $ruta = htmlspecialchars($rowRad['ruta_archivo']);
                                $nombreArchivo = htmlspecialchars(basename($ruta));
                                $fecha = new DateTime($rowRad['fecha_subida']);
                                $fechaFormateada = $fecha->format('d/m/Y H:i');

                                $response .= <<<HTML
                                <div class="radiografia-card">
                                    <div class="radiografia-card-image-wrapper">
                                        <img class="radiografia-card-img" src="{$ruta}" alt="Radiografía {$rowRad['id_radiografia']}">
                                    </div>
                                    <div class="radiografia-card-body">
                                        <div>
                                            <p class="radiografia-card-info"><strong>ID:</strong> {$rowRad['id_radiografia']}</p>
                                            <p class="radiografia-card-info"><strong>Fecha:</strong> {$fechaFormateada}</p>
                                        </div>
                                        <div class="radiografia-card-actions">
                                            <a href="{$ruta}" target="_blank" class="boton-accion boton-ampliar">
                                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" stroke="#7bb0ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                Ampliar
                                            </a>
                                            <a href="{$ruta}" download="{$nombreArchivo}" class="boton-accion boton-descargar">
                                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M12 16v-8M8 12l4 4 4-4M4 20h16" stroke="#8fffa0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                Descargar
                                            </a>
                                        </div>
                                    </div>
                                </div>
HTML;
                            }
                            $response .= '</div>';
                        } else {
                            $response = "El paciente " . htmlspecialchars($patient['nombre_completo']) . " no tiene radiografías registradas.";
                        }
                        $radStmt->close();
                    }
                } else {
                    $response = "❌ No se encontró ningún paciente con la cédula proporcionada. Por favor, verifíquela.";
                }
                $stmt->close();
            }
        } else {
            $response = "⚠️ Para mostrar las radiografías, es necesario que proporcione la cédula de identidad del paciente.\n\n";
            $response .= "Ejemplo: *'Mostrar radiografías del paciente con cédula 12345678'*";
        }
        $answered = true;
    }
    
    // CASO 2: Información completa de un paciente
    $infoKeywords = ['informacion del paciente', 'datos del paciente', 'historial de', 'ficha de', 'mostrar paciente', 'buscar paciente'];
    if (!$answered && checkKeywords($originalQuestion, $infoKeywords)) {
        $identifier = extractPatientIdentifier($originalQuestion);
        if ($identifier) {
            $result = getCompletePatientInfo($conn, $identifier);
            $response = $result['response'];
        } else {
            $response = "Por favor, especifique el nombre o la cédula del paciente que desea consultar. Ejemplo: 'información del paciente con cédula 12345678'";
        }
        $answered = true;
    }
    
    // CASO 3: Contar pacientes
    $countKeywords = ['cuantos pacientes', 'numero de pacientes', 'total de pacientes', 'cantidad de pacientes'];
    if (!$answered && checkKeywords($originalQuestion, $countKeywords)) {
        $result = $conn->query("SELECT COUNT(*) AS total FROM paciente");
        $row = $result->fetch_assoc();
        $response = "👥 **ESTADÍSTICAS DE PACIENTES**\n\n";
        $response .= "📊 Total de pacientes registrados: **" . $row['total'] . "**";
        $answered = true;
    }

    // CASO 4: Consulta a Gemini para temas dentales/clínicos
    if (!$answered) {
        $dentalKeywords = [
            'periodontitis', 'gingivitis', 'enfermedad periodontal', 'encia', 'encias',
            'sarro', 'placa bacteriana', 'sangrado', 'bolsa periodontal', 'perdida osea',
            'tratamiento dental', 'cuidado bucal', 'salud oral', 'higiene oral',
            'odontologo', 'dentista', 'diente', 'muela', 'carie', 'endodoncia',
            'periodoncia', 'ortodoncia', 'implante', 'blanqueamiento', 'limpieza dental',
            'ferula', 'corona', 'puente dental', 'protesis', 'extraccion', 'brackets',
            'sensibilidad', 'bruxismo', 'halitosis', 'xerostomia', 'boca seca',
            'afta', 'llaga', 'herpes', 'infeccion', 'absceso', 'flemon', 'fractura dental',
            'raspado', 'alisado radicular', 'curetaje', 'cirugia periodontal',
            'que es', 'como se trata', 'sintomas', 'diagnostico', 'prevencion',
            'diabetes', 'fumador', 'embarazo', 'medicamentos', 'antibioticos'
        ];
        
        $isDentalTopic = checkKeywords($normalizedQuestion, $dentalKeywords);

        if ($isDentalTopic) {
            // Detección de contexto especial
            $contextoEspecial = null;
            
            if (strpos($normalizedQuestion, 'diabet') !== false || strpos($normalizedQuestion, 'glucemi') !== false) {
                $contextoEspecial = 'diabetes';
            } elseif (strpos($normalizedQuestion, 'neurodegener') !== false || strpos($normalizedQuestion, 'alzheimer') !== false || 
                     strpos($normalizedQuestion, 'parkinson') !== false || strpos($normalizedQuestion, 'demencia') !== false) {
                $contextoEspecial = 'neurodegenerativas';
            }
            
            $respuestaGemini = consultarGemini($originalQuestion, $contextoEspecial);
            
            if ($respuestaGemini !== false) {
                // Convertir markdown a HTML básico para mejor presentación
                $response = str_replace('**', '<strong>', $respuestaGemini);
                $response = str_replace('**', '</strong>', $response);
                $response = str_replace('###', '<h3>', $response);
                $response = str_replace('##', '<h2>', $response);
                $response = str_replace('#', '<h1>', $response);
                $response = nl2br($response);
            } else {
                $response = "❌ No pude conectar con el sistema de asistencia clínica en este momento. Por favor, inténtalo más tarde.";
            }
            
            $answered = true;
        }
    }

    // Respuesta de ayuda por defecto
      if (!$answered) {
        $response = "🤖 **ASISTENTE CLÍNICO - AYUDA**\n\n";
        $response .= "Puedo asistirle con las siguientes consultas:\n\n";
        $response .= "👤 **PACIENTES:**\n";
        $response .= "• 'Información del paciente con cédula 12345678'\n";
        $response .= "• 'Datos del paciente Juan Pérez'\n\n";
        $response .= "📸 **RADIOGRAFÍAS:**\n";
        $response .= "• 'Mostrar radiografías del paciente con cédula 12345678'\n\n";
        $response .= "📊 **ESTADÍSTICAS:**\n";
        $response .= "• '¿Cuántos pacientes hay registrados?'\n\n";
        $response .= "💡 *Para resultados precisos, utilice la cédula de identidad del paciente.*";
    }

    echo json_encode(['success' => true, 'response' => $response]);
    exit;
}
// Método no permitido
echo json_encode(['success' => false, 'message' => 'Método no permitido.']);

?>