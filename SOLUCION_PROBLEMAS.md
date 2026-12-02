# 🔧 Solución de Problemas - Chatbot

## ✅ Cambios Realizados

He agregado **manejo robusto de errores** y **logging detallado** para identificar y solucionar cualquier problema:

### 1. **Manejo de Errores en `consultarGeminiConBaseDatos()`**
- ✅ Validación de respuesta de cURL
- ✅ Validación de código HTTP
- ✅ Validación de JSON
- ✅ Validación de estructura de respuesta
- ✅ Try-catch para excepciones
- ✅ Logging detallado de errores

### 2. **Manejo de Errores en Procesamiento Principal**
- ✅ Validación de tipo de datos (array)
- ✅ Validación de claves requeridas
- ✅ Try-catch general
- ✅ Mensajes de error claros

---

## 🔍 Cómo Verificar los Errores

### **Opción 1: Ver logs de PHP**

En XAMPP, los logs están en:
```
C:\xampp\apache\logs\error.log
```

Abre este archivo y busca líneas que contengan:
- "Error en chatbot"
- "Excepción en chatbot"
- "Error cURL"
- "Error HTTP"

### **Opción 2: Habilitar display_errors (solo para desarrollo)**

Agrega esto al inicio de `chatbot.php` (temporalmente):
```php
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

---

## 🧪 Prueba Paso a Paso

### **1. Verifica la conexión a la base de datos**

Abre tu navegador y ve a:
```
http://localhost/Prueba_tesis/chatbot.php
```

Si ves:
```json
{"success":false,"message":"Método no permitido."}
```
✅ La conexión a BD está bien (el archivo se carga correctamente)

### **2. Prueba una consulta simple**

Usa el inspector de red del navegador (F12) y envía una petición POST a `chatbot.php`:

```javascript
fetch('http://localhost/Prueba_tesis/chatbot.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        question: 'Hola'
    })
})
.then(r => r.json())
.then(data => console.log(data))
.catch(err => console.error(err));
```

### **3. Revisa la consola del navegador**

Busca errores en:
- Console (errores JavaScript)
- Network (errores HTTP)

---

## 🐛 Posibles Causas del Error

### **1. Problema con la API de Gemini**
**Síntoma:** Error HTTP 400, 401, 403, o 429

**Solución:**
- Verifica que la API key sea válida
- Verifica que no hayas excedido el límite de cuota
- Revisa el log de errores para ver el mensaje exacto

### **2. Problema con la Base de Datos**
**Síntoma:** Error al obtener datos

**Solución:**
- Verifica que la tabla `paciente` exista
- Verifica que haya datos en la tabla
- Revisa `conexion.php` para asegurar que la conexión sea correcta

### **3. Problema con PHP**
**Síntoma:** Error 500 o página en blanco

**Solución:**
- Verifica que PHP esté actualizado (mínimo 7.4)
- Verifica que las extensiones necesarias estén habilitadas:
  - `php_mysqli`
  - `php_curl`
  - `php_mbstring`

### **4. Problema con JSON**
**Síntoma:** "Error al decodificar JSON"

**Solución:**
- Verifica que la respuesta de Gemini sea válida
- Revisa el log para ver la respuesta raw

---

## 🔧 Soluciones Rápidas

### **Solución 1: Reiniciar Apache**
1. Abre el Panel de Control de XAMPP
2. Detén Apache
3. Inicia Apache nuevamente

### **Solución 2: Limpiar caché del navegador**
1. Presiona `Ctrl + Shift + Delete`
2. Limpia caché y cookies
3. Recarga la página

### **Solución 3: Verificar permisos**
Asegúrate de que la carpeta tenga permisos de lectura/escritura

---

## 📋 Checklist de Diagnóstico

Marca cada item después de verificarlo:

- [ ] Apache está corriendo
- [ ] MySQL está corriendo
- [ ] La base de datos existe y tiene datos
- [ ] El archivo `conexion.php` tiene las credenciales correctas
- [ ] La API key de Gemini es válida
- [ ] No hay errores en el log de Apache
- [ ] El navegador no muestra errores en la consola
- [ ] La extensión `php_curl` está habilitada
- [ ] La extensión `php_mysqli` está habilitada

---

## 💡 Prueba de Diagnóstico Automático

Crea un archivo `test_chatbot.php` en la misma carpeta:

```php
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Diagnóstico del Chatbot</h1>";

// 1. Verificar conexión a BD
echo "<h2>1. Conexión a Base de Datos</h2>";
include "conexion.php";
if ($conn && !$conn->connect_error) {
    echo "✅ Conexión exitosa<br>";
    
    // Verificar tabla paciente
    $result = $conn->query("SELECT COUNT(*) as total FROM paciente");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "✅ Tabla 'paciente' existe con " . $row['total'] . " registros<br>";
    } else {
        echo "❌ Error al consultar tabla 'paciente': " . $conn->error . "<br>";
    }
} else {
    echo "❌ Error de conexión: " . ($conn ? $conn->connect_error : 'No se pudo inicializar $conn') . "<br>";
}

// 2. Verificar extensiones PHP
echo "<h2>2. Extensiones PHP</h2>";
echo "cURL: " . (extension_loaded('curl') ? "✅ Habilitada" : "❌ No habilitada") . "<br>";
echo "MySQLi: " . (extension_loaded('mysqli') ? "✅ Habilitada" : "❌ No habilitada") . "<br>";
echo "MBString: " . (extension_loaded('mbstring') ? "✅ Habilitada" : "❌ No habilitada") . "<br>";

// 3. Verificar API de Gemini
echo "<h2>3. API de Gemini</h2>";
$geminiApiKey = "AIzaSyBAjyHqeDNLrIoSues0rLZZnv9az6FIv1g";
$geminiApiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . $geminiApiKey;

$testRequest = [
    'contents' => [['role' => 'user', 'parts' => [['text' => 'Hola']]]]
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
    echo "❌ Error cURL: " . $curlError . "<br>";
} else if ($httpCode === 200) {
    echo "✅ API de Gemini funcionando correctamente<br>";
} else {
    echo "❌ Error HTTP: " . $httpCode . "<br>";
    echo "Respuesta: " . htmlspecialchars(substr($response, 0, 200)) . "<br>";
}

echo "<h2>4. Versión de PHP</h2>";
echo "Versión: " . phpversion() . "<br>";

echo "<h2>✅ Diagnóstico Completo</h2>";
echo "<p>Si todos los items muestran ✅, el chatbot debería funcionar correctamente.</p>";
?>
```

Luego abre: `http://localhost/Prueba_tesis/test_chatbot.php`

---

## 📞 Si el Problema Persiste

1. **Copia el contenido del log de errores** (`C:\xampp\apache\logs\error.log`)
2. **Ejecuta el diagnóstico automático** (`test_chatbot.php`)
3. **Toma una captura de pantalla** del error en el navegador
4. **Comparte esta información** para ayudarte mejor

---

## 🎯 Siguiente Paso

**Ejecuta el diagnóstico automático** creando el archivo `test_chatbot.php` y ábrelo en tu navegador. Esto te dirá exactamente qué está fallando.
