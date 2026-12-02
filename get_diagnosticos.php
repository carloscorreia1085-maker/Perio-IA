<?php
include "conexion.php";

header('Content-Type: application/json');

$response = [
    'success' => false,
    'message' => 'Error desconocido',
    'diagnosticos' => []
];

try {
    if (!isset($_GET['id_paciente'])) {
        throw new Exception('ID de paciente no proporcionado');
    }

    $idPaciente = intval($_GET['id_paciente']);
    
    $query = "SELECT d.id_diagnostico, d.id_paciente, d.descripcion_diagnostico, 
                     d.id_radiografia, d.fecha_diagnostico,
                     p.nombre_paciente AS paciente_nombre, p.apellido_paciente AS paciente_apellido
              FROM diagnostico d
              LEFT JOIN paciente p ON d.id_paciente = p.id_paciente
              WHERE d.id_paciente = ?
              ORDER BY d.fecha_diagnostico DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $idPaciente);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Formatear las fechas
            $fecha = $row['fecha_diagnostico'];
            $fecha_corta = '';
            $fecha_formateada = '';
            
            if ($fecha) {
                $dateObj = new DateTime($fecha);
                $fecha_corta = $dateObj->format('d/m/Y');
                $fecha_formateada = $dateObj->format('d/m/Y H:i');
                
                // Si quieres formato más elaborado en español (opcional)
                $meses = [
                    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
                ];
                $dia = $dateObj->format('d');
                $mes = $meses[(int)$dateObj->format('n')];
                $año = $dateObj->format('Y');
                $fecha_formateada = "$dia de $mes de $año";
            }
            
            $response['diagnosticos'][] = [
                'id_diagnostico' => $row['id_diagnostico'],
                'id_paciente' => $row['id_paciente'],
                'descripcion_diagnostico' => $row['descripcion_diagnostico'],
                'id_radiografia' => $row['id_radiografia'],
                'fecha_diagnostico' => $row['fecha_diagnostico'],
                'fecha_corta' => $fecha_corta,
                'fecha_formateada' => $fecha_formateada,
                'paciente_nombre' => $row['paciente_nombre'],
                'paciente_apellido' => $row['paciente_apellido']
            ];
        }
        $response['success'] = true;
        $response['message'] = 'Diagnósticos obtenidos correctamente';
    } else {
        $response['success'] = true;
        $response['message'] = 'No se encontraron diagnósticos para este paciente';
    }
    
    $stmt->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
} finally {
    $conn->close();
}

echo json_encode($response);
?>