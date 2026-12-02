<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id_paciente']);
    $nombre = $_POST['nombre_paciente'];
    $apellido = $_POST['apellido_paciente'];
    $cedula = $_POST['cedula_paciente'];
    $telefono = $_POST['telefono_paciente'] ?? null;
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? null;
    $genero = $_POST['genero'] ?? null;
    $correo = $_POST['correo_paciente'] ?? null;
    $diabetes = $_POST['diabetes_paciente'] ?? null;
    $fumador = $_POST['fumador_paciente'] ?? null;
    $alergias = $_POST['alergias_paciente'] ?? null;
    $eliminarFoto = isset($_POST['eliminar_foto']) ? intval($_POST['eliminar_foto']) : 0;

    // Manejo de fotografía
    $foto = null;
    if ($eliminarFoto === 1) {
        $sql = "UPDATE paciente SET fotografia_paciente = NULL WHERE id_paciente = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
    } elseif (!empty($_FILES['fotografia_paciente']['tmp_name'])) {
        $foto = file_get_contents($_FILES['fotografia_paciente']['tmp_name']);
        $sql = "UPDATE paciente 
                SET nombre_paciente=?, apellido_paciente=?, cedula_paciente=?, telefono_paciente=?, fecha_nacimiento=?, genero=?, correo_paciente=?, diabetes_paciente=?, fumador_paciente=?, alergias_paciente=?, fotografia_paciente=? 
                WHERE id_paciente=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssbi", 
            $nombre, $apellido, $cedula, $telefono, $fecha_nacimiento, $genero, $correo, $diabetes, $fumador, $alergias, $foto, $id
        );
        $stmt->send_long_data(10, $foto);
        $stmt->execute();
        echo json_encode(['success' => true]);
        exit;
    }

    // Si no se subió foto, actualizar sin tocar fotografía
    $sql = "UPDATE paciente 
            SET nombre_paciente=?, apellido_paciente=?, cedula_paciente=?, telefono_paciente=?, fecha_nacimiento=?, genero=?, correo_paciente=?, diabetes_paciente=?, fumador_paciente=?, alergias_paciente=? 
            WHERE id_paciente=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssi", 
        $nombre, $apellido, $cedula, $telefono, $fecha_nacimiento, $genero, $correo, $diabetes, $fumador, $alergias, $id
    );

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar']);
    }
}
?>