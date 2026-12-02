<?php
// ARCHIVO: actualizar_paciente.php
include 'conexion.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recoger datos del formulario
    $id_paciente = $conn->real_escape_string($_POST['id_paciente']);
    $nombre = $conn->real_escape_string($_POST['nombre_paciente']);
    $apellido = $conn->real_escape_string($_POST['apellido_paciente']);
    $cedula = $conn->real_escape_string($_POST['cedula_paciente']);
    $telefono = isset($_POST['telefono_paciente']) ? $conn->real_escape_string($_POST['telefono_paciente']) : null;
    $fecha_nacimiento = isset($_POST['fecha_nacimiento']) ? $conn->real_escape_string($_POST['fecha_nacimiento']) : null;
    $genero = isset($_POST['genero']) ? $conn->real_escape_string($_POST['genero']) : null;
    $correo = isset($_POST['correo_paciente']) ? $conn->real_escape_string($_POST['correo_paciente']) : null;
    $diabetes = isset($_POST['diabetes_paciente']) ? $conn->real_escape_string($_POST['diabetes_paciente']) : null;
    $fumador = isset($_POST['fumador_paciente']) ? $conn->real_escape_string($_POST['fumador_paciente']) : null;
    $alergias = isset($_POST['alergias_paciente']) ? $conn->real_escape_string($_POST['alergias_paciente']) : null;
    
    // Verificar si se subió una nueva foto
    $foto_data = null;
    if (isset($_FILES['fotografia_paciente']) && $_FILES['fotografia_paciente']['error'] == UPLOAD_ERR_OK) {
        // Validar tipo de archivo
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $file_type = $_FILES['fotografia_paciente']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            // Validar tamaño (máximo 2MB)
            if ($_FILES['fotografia_paciente']['size'] <= 2 * 1024 * 1024) {
                $foto_data = $conn->real_escape_string(file_get_contents($_FILES['fotografia_paciente']['tmp_name']));
            } else {
                echo json_encode(['success' => false, 'message' => 'La imagen es demasiado grande. Máximo 2MB permitido.']);
                exit;
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Tipo de archivo no permitido. Use JPG, PNG o GIF.']);
            exit;
        }
    }
    
    // Construir la consulta SQL
    $sql = "UPDATE paciente SET 
            nombre_paciente = '$nombre',
            apellido_paciente = '$apellido',
            cedula_paciente = '$cedula',
            telefono_paciente = " . ($telefono ? "'$telefono'" : "NULL") . ",
            fecha_nacimiento = " . ($fecha_nacimiento ? "'$fecha_nacimiento'" : "NULL") . ",
            genero = " . ($genero ? "'$genero'" : "NULL") . ",
            correo_paciente = " . ($correo ? "'$correo'" : "NULL") . ",
            diabetes_paciente = " . ($diabetes ? "'$diabetes'" : "NULL") . ",
            fumador_paciente = " . ($fumador ? "'$fumador'" : "NULL") . ",
            alergias_paciente = " . ($alergias ? "'$alergias'" : "NULL");
    
    // Si hay una nueva foto, agregarla a la consulta
    if ($foto_data !== null) {
        $sql .= ", fotografia_paciente = '$foto_data'";
    }
    
    $sql .= " WHERE id_paciente = '$id_paciente'";
    
    // Ejecutar la consulta
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Paciente actualizado correctamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}

$conn->close();
?>