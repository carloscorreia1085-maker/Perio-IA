<?php
header('Content-Type: application/json');
session_start();

// Incluir archivo de conexión a la base de datos
require_once 'conexion.php';

// Función para sanitizar datos
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Verificar método de solicitud
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido. Se esperaba POST'
    ]);
    exit;
}

// Obtener y sanitizar datos del formulario
$nombre_paciente = sanitizeInput($_POST['nombre_paciente'] ?? '');
$apellido_paciente = sanitizeInput($_POST['apellido_paciente'] ?? '');
$cedula_paciente = sanitizeInput($_POST['cedula_paciente'] ?? '');
$fecha_nacimiento = sanitizeInput($_POST['fecha_nacimiento'] ?? '');
$genero = sanitizeInput($_POST['genero'] ?? '');
$telefono_paciente = sanitizeInput($_POST['telefono_paciente'] ?? '');
$correo_paciente = sanitizeInput($_POST['correo_paciente'] ?? '');
$diabetes_paciente = sanitizeInput($_POST['diabetes_paciente'] ?? 'No');
$fumador_paciente = sanitizeInput($_POST['fumador_paciente'] ?? 'No fuma');
$alergias_paciente = sanitizeInput($_POST['alergias_paciente'] ?? '');

// Procesar la fotografía
$fotografia_paciente = null;
if (isset($_FILES['fotografia_paciente']) && $_FILES['fotografia_paciente']['error'] === UPLOAD_ERR_OK) {
    $uploadedFile = $_FILES['fotografia_paciente'];
    
    // Validar tipo de archivo
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $fileType = strtolower($uploadedFile['type']);
    
    if (in_array($fileType, $allowedTypes)) {
        // Validar tamaño (5MB máximo)
        if ($uploadedFile['size'] <= 5 * 1024 * 1024) {
            // Leer el contenido del archivo
            $fotografia_paciente = file_get_contents($uploadedFile['tmp_name']);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'La imagen es demasiado grande. Tamaño máximo: 5MB'
            ]);
            exit;
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Formato de imagen no válido. Use JPG, PNG o GIF'
        ]);
        exit;
    }
} elseif (isset($_FILES['fotografia_paciente']) && $_FILES['fotografia_paciente']['error'] !== UPLOAD_ERR_NO_FILE) {
    // Si hay un error diferente a "no file"
    $uploadErrors = [
        UPLOAD_ERR_INI_SIZE => 'El archivo excede el tamaño máximo permitido',
        UPLOAD_ERR_FORM_SIZE => 'El archivo excede el tamaño máximo del formulario',
        UPLOAD_ERR_PARTIAL => 'El archivo se subió parcialmente',
        UPLOAD_ERR_NO_TMP_DIR => 'Falta directorio temporal',
        UPLOAD_ERR_CANT_WRITE => 'Error al escribir el archivo',
        UPLOAD_ERR_EXTENSION => 'Extensión de archivo no permitida'
    ];
    
    $errorMessage = $uploadErrors[$_FILES['fotografia_paciente']['error']] ?? 'Error desconocido al subir el archivo';
    echo json_encode([
        'success' => false,
        'message' => $errorMessage
    ]);
    exit;
}

// Validar campos obligatorios
$errors = [];

if (empty($nombre_paciente)) {
    $errors[] = 'El nombre es obligatorio';
}

if (empty($apellido_paciente)) {
    $errors[] = 'El apellido es obligatorio';
}

if (empty($cedula_paciente)) {
    $errors[] = 'La cédula es obligatoria';
} elseif (!preg_match('/^[0-9]{7,20}$/', $cedula_paciente)) {
    $errors[] = 'La cédula debe contener solo números (7-20 dígitos)';
}

if (empty($fecha_nacimiento)) {
    $errors[] = 'La fecha de nacimiento es obligatoria';
} else {
    // Validar formato fecha
    $d = DateTime::createFromFormat('Y-m-d', $fecha_nacimiento);
    if (!$d || $d->format('Y-m-d') !== $fecha_nacimiento) {
        $errors[] = 'Formato de fecha de nacimiento inválido';
    }
}

if (empty($genero)) {
    $errors[] = 'El género es obligatorio';
} elseif (!in_array($genero, ['M', 'F'])) {
    $errors[] = 'Género no válido';
}

if (empty($telefono_paciente)) {
    $errors[] = 'El teléfono es obligatorio';
} elseif (!preg_match('/^[0-9]{7,15}$/', $telefono_paciente)) {
    $errors[] = 'Teléfono no válido (solo números, 7-15 dígitos)';
}

if (!empty($correo_paciente) && !filter_var($correo_paciente, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'El formato del correo electrónico no es válido';
}

// Verificar si hay errores
if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'message' => implode('<br>', $errors)
    ]);
    exit;
}

try {
    // Verificar si la cédula ya existe
    $stmt = $conn->prepare("SELECT id_paciente FROM paciente WHERE cedula_paciente = ?");
    $stmt->bind_param("s", $cedula_paciente);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Ya existe un paciente registrado con esta cédula'
        ]);
        exit;
    }

    // Insertar nuevo paciente
    $query = "INSERT INTO paciente (
        nombre_paciente, 
        apellido_paciente, 
        cedula_paciente, 
        fecha_nacimiento, 
        genero, 
        telefono_paciente, 
        correo_paciente, 
        diabetes_paciente, 
        fumador_paciente, 
        alergias_paciente,
        fotografia_paciente,
        fecha_registro
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        throw new Exception('Error al preparar la consulta: ' . $conn->error);
    }

    $stmt->bind_param(
        "ssssssssss" . ($fotografia_paciente ? "b" : "s"),
        $nombre_paciente,
        $apellido_paciente,
        $cedula_paciente,
        $fecha_nacimiento,
        $genero,
        $telefono_paciente,
        $correo_paciente,
        $diabetes_paciente,
        $fumador_paciente,
        $alergias_paciente,
        $fotografia_paciente
    );

    if ($fotografia_paciente) {
        $stmt->send_long_data(10, $fotografia_paciente);
    }

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Paciente registrado exitosamente',
            'patient_id' => $stmt->insert_id
        ]);
    } else {
        throw new Exception('Error al ejecutar la consulta: ' . $stmt->error);
    }
} catch (Exception $e) {
    error_log('Error en guardar_paciente.php: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error en el servidor al registrar el paciente',
        'error' => $e->getMessage() // Solo para desarrollo, quitar en producción
    ]);
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}
?>