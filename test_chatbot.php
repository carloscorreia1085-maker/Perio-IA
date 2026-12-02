<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnóstico del Chatbot</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        h1 {
            color: #2c3e50;
            border-bottom: 3px solid #3498db;
            padding-bottom: 10px;
        }
        h2 {
            color: #34495e;
            margin-top: 30px;
            background: #ecf0f1;
            padding: 10px;
            border-left: 4px solid #3498db;
        }
        .success {
            color: #27ae60;
            font-weight: bold;
        }
        .error {
            color: #e74c3c;
            font-weight: bold;
        }
        .info {
            background: #fff;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .code {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 10px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            overflow-x: auto;
        }
        .summary {
            background: #3498db;
            color: white;
            padding: 20px;
            border-radius: 5px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <h1>🔧 Diagnóstico del Chatbot</h1>
    
    <?php
    $allOk = true;
    
    // 1. Verificar conexión a BD
    echo "<h2>1. Conexión a Base de Datos</h2>";
    echo "<div class='info'>";
    
    if (file_exists("conexion.php")) {
        include "conexion.php";
        if ($conn && !$conn->connect_error) {
            echo "<span class='success'>✅ Conexión exitosa</span><br>";
            
            // Verificar tabla paciente
            $result = $conn->query("SELECT COUNT(*) as total FROM paciente");
            if ($result) {
                $row = $result->fetch_assoc();
                echo "<span class='success'>✅ Tabla 'paciente' existe con " . $row['total'] . " registros</span><br>";
                
                if ($row['total'] == 0) {
                    echo "<span class='error'>⚠️ Advertencia: No hay pacientes registrados</span><br>";
                }
            } else {
                echo "<span class='error'>❌ Error al consultar tabla 'paciente': " . $conn->error . "</span><br>";
                $allOk = false;
            }
            
            // Verificar tabla diagnostico
            $result = $conn->query("SELECT COUNT(*) as total FROM diagnostico");
            if ($result) {
                $row = $result->fetch_assoc();
                echo "<span class='success'>✅ Tabla 'diagnostico' existe con " . $row['total'] . " registros</span><br>";
            }
            
            // Verificar tabla radiografia
            $result = $conn->query("SELECT COUNT(*) as total FROM radiografia");
            if ($result) {
                $row = $result->fetch_assoc();
                echo "<span class='success'>✅ Tabla 'radiografia' existe con " . $row['total'] . " registros</span><br>";
            }
        } else {
            echo "<span class='error'>❌ Error de conexión: " . ($conn ? $conn->connect_error : 'No se pudo inicializar $conn') . "</span><br>";
            $allOk = false;
        }
    } else {
        echo "<span class='error'>❌ Archivo conexion.php no encontrado</span><br>";
        $allOk = false;
    }
    
    echo "</div>";
    
    // 2. Verificar extensiones PHP
    echo "<h2>2. Extensiones PHP</h2>";
    echo "<div class='info'>";
    
    $extensions = [
        'curl' => 'cURL (necesaria para API de Gemini)',
        'mysqli' => 'MySQLi (necesaria para base de datos)',
        'mbstring' => 'MBString (necesaria para texto UTF-8)',
        'json' => 'JSON (necesaria para API)'
    ];
    
    foreach ($extensions as $ext => $description) {
        if (extension_loaded($ext)) {
            echo "<span class='success'>✅ $description</span><br>";
        } else {
            echo "<span class='error'>❌ $description - NO HABILITADA</span><br>";
            $allOk = false;
        }
    }
    
    echo "</div>";
    
    // 3. Verificar API de Gemini
    echo "<h2>3. API de Gemini</h2>";
    echo "<div class='info'>";
    
    $geminiApiKey = "AIzaSyBAjyHqeDNLrIoSues0rLZZnv9az6FIv1g";
    $geminiApiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . $geminiApiKey;
    
    $testRequest = [
        'contents' => [['role' => 'user', 'parts' => [['text' => 'Hola, responde solo "OK"']]]]
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $geminiApiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testRequest));
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    if ($curlError) {
        echo "<span class='error'>❌ Error cURL: " . htmlspecialchars($curlError) . "</span><br>";
        $allOk = false;
    } else if ($httpCode === 200) {
        echo "<span class='success'>✅ API de Gemini funcionando correctamente</span><br>";
        
        $data = json_decode($response, true);
        if ($data && isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            echo "<span class='success'>✅ Respuesta recibida: " . htmlspecialchars(substr($data['candidates'][0]['content']['parts'][0]['text'], 0, 50)) . "</span><br>";
        }
    } else {
        echo "<span class='error'>❌ Error HTTP: " . $httpCode . "</span><br>";
        echo "<div class='code'>" . htmlspecialchars(substr($response, 0, 500)) . "</div>";
        $allOk = false;
    }
    
    echo "</div>";
    
    // 4. Verificar archivos necesarios
    echo "<h2>4. Archivos del Sistema</h2>";
    echo "<div class='info'>";
    
    $files = [
        'chatbot.php' => 'Archivo principal del chatbot',
        'conexion.php' => 'Configuración de base de datos',
        'index.php' => 'Página principal (opcional)'
    ];
    
    foreach ($files as $file => $description) {
        if (file_exists($file)) {
            echo "<span class='success'>✅ $file - $description</span><br>";
        } else {
            echo "<span class='error'>⚠️ $file - $description (no encontrado)</span><br>";
        }
    }
    
    echo "</div>";
    
    // 5. Información del sistema
    echo "<h2>5. Información del Sistema</h2>";
    echo "<div class='info'>";
    echo "Versión de PHP: <strong>" . phpversion() . "</strong><br>";
    echo "Sistema Operativo: <strong>" . PHP_OS . "</strong><br>";
    echo "Servidor: <strong>" . $_SERVER['SERVER_SOFTWARE'] . "</strong><br>";
    echo "Directorio actual: <strong>" . __DIR__ . "</strong><br>";
    echo "</div>";
    
    // 6. Prueba de funciones del chatbot
    echo "<h2>6. Prueba de Funciones del Chatbot</h2>";
    echo "<div class='info'>";
    
    if (file_exists("chatbot.php")) {
        // Verificar que las funciones existan
        $chatbotContent = file_get_contents("chatbot.php");
        
        $functions = [
            'analyzeUserIntent' => 'Análisis de intención del usuario',
            'getSpecificDatabaseInfo' => 'Obtención de datos específicos',
            'consultarGeminiConBaseDatos' => 'Consulta a Gemini',
            'generateRadiographyHTML' => 'Generación de HTML de radiografías'
        ];
        
        foreach ($functions as $func => $description) {
            if (strpos($chatbotContent, "function $func") !== false) {
                echo "<span class='success'>✅ Función $func - $description</span><br>";
            } else {
                echo "<span class='error'>❌ Función $func - $description (no encontrada)</span><br>";
                $allOk = false;
            }
        }
    } else {
        echo "<span class='error'>❌ No se puede verificar chatbot.php</span><br>";
        $allOk = false;
    }
    
    echo "</div>";
    
    // Resumen final
    echo "<div class='summary'>";
    if ($allOk) {
        echo "<h2>✅ Diagnóstico Completo: TODO OK</h2>";
        echo "<p>El chatbot debería funcionar correctamente. Si aún tienes problemas:</p>";
        echo "<ul>";
        echo "<li>Verifica el log de errores de Apache: <code>C:\\xampp\\apache\\logs\\error.log</code></li>";
        echo "<li>Abre la consola del navegador (F12) y busca errores JavaScript</li>";
        echo "<li>Prueba con una pregunta simple como 'Hola'</li>";
        echo "</ul>";
    } else {
        echo "<h2>❌ Se Encontraron Problemas</h2>";
        echo "<p>Revisa los items marcados con ❌ arriba y corrígelos antes de usar el chatbot.</p>";
        echo "<p><strong>Acciones recomendadas:</strong></p>";
        echo "<ul>";
        echo "<li>Si falta alguna extensión PHP, habilítala en <code>php.ini</code></li>";
        echo "<li>Si hay error de conexión a BD, verifica <code>conexion.php</code></li>";
        echo "<li>Si hay error con Gemini, verifica tu API key y conexión a internet</li>";
        echo "</ul>";
    }
    echo "</div>";
    ?>
    
    <div style="margin-top: 30px; padding: 20px; background: #fff; border-radius: 5px;">
        <h3>🧪 Prueba Manual del Chatbot</h3>
        <p>Si todo está OK, prueba el chatbot con esta petición:</p>
        <div class="code">
fetch('chatbot.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ question: 'Hola' })
})
.then(r => r.json())
.then(data => console.log(data))
.catch(err => console.error(err));
        </div>
        <p>Copia este código en la consola del navegador (F12) y presiona Enter.</p>
    </div>
</body>
</html>
