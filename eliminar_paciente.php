<?php
// Desactivar la visualización de errores para evitar que rompan el JSON
error_reporting(E_ALL);
ini_set('display_errors', 0);

include "conexion.php";

header('Content-Type: application/json');

// Capturar cualquier error inesperado y devolverlo como JSON
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error && ($error['type'] === E_ERROR || $error['type'] === E_PARSE || $error['type'] === E_COMPILE_ERROR)) {
        ob_clean();
        echo json_encode([
            'success' => false,
            'message' => 'Error crítico en el servidor: ' . $error['message']
        ]);
    }
});

ob_start(); // Iniciar búfer de salida

try {
    // Obtener los datos enviados desde JavaScript
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (!isset($data['id_paciente'])) {
        throw new Exception('ID de paciente no proporcionado.');
    }

    $id_paciente = intval($data['id_paciente']);

    // Habilitar reporte de errores de mysqli para capturar excepciones
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    // Iniciar transacción
    $conn->begin_transaction();

    // 1. Eliminar diagnósticos
    $stmt_diag = $conn->prepare("DELETE FROM diagnostico WHERE id_paciente = ?");
    $stmt_diag->bind_param("i", $id_paciente);
    $stmt_diag->execute();
    $stmt_diag->close();

    // 2. Eliminar radiografías
    $stmt_rad = $conn->prepare("DELETE FROM radiografia WHERE id_paciente = ?");
    $stmt_rad->bind_param("i", $id_paciente);
    $stmt_rad->execute();
    $stmt_rad->close();

    // 3. Eliminar periodontogramas (tabla: periodontogramas)
    $stmt_perio = $conn->prepare("DELETE FROM periodontogramas WHERE id_paciente = ?");
    $stmt_perio->bind_param("i", $id_paciente);
    $stmt_perio->execute();
    $stmt_perio->close();

    // 4. Eliminar paciente (columna: id_paciente)
    $stmt_pac = $conn->prepare("DELETE FROM paciente WHERE id_paciente = ?");
    $stmt_pac->bind_param("i", $id_paciente);
    $stmt_pac->execute();
    
    $affected = $stmt_pac->affected_rows;
    $stmt_pac->close();

    if ($affected > 0) {
        $conn->commit();
        ob_clean(); // Limpiar cualquier salida accidental
        echo json_encode([
            'success' => true, 
            'message' => 'Paciente y todos sus registros han sido eliminados correctamente.'
        ]);
    } else {
        $conn->rollback();
        ob_clean();
        echo json_encode([
            'success' => false, 
            'message' => 'No se encontró el paciente o no se pudo realizar la eliminación.'
        ]);
    }

} catch (Exception $e) {
    if (isset($conn) && $conn->connect_errno == 0 && $conn->ping()) {
        $conn->rollback();
    }
    ob_clean();
    echo json_encode([
        'success' => false, 
        'message' => 'Error al eliminar: ' . $e->getMessage()
    ]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>
