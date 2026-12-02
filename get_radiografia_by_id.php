<?php
include "conexion.php";

header('Content-Type: application/json');

$response = [
    'success' => false,
    'message' => 'Error desconocido',
    'radiografia' => null
];

try {
    if (!isset($_GET['id'])) {
        throw new Exception('ID de radiografía no proporcionado');
    }

    $idRadiografia = intval($_GET['id']);
    
    $query = "SELECT r.id_radiografia, r.id_paciente, r.ruta_archivo, r.fecha_subida,
                     p.nombre_paciente, p.apellido_paciente
              FROM radiografia r
              LEFT JOIN paciente p ON r.id_paciente = p.id_paciente
              WHERE r.id_radiografia = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $idRadiografia);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Verificar si el archivo existe
        if (file_exists($row['ruta_archivo'])) {
            $response['radiografia'] = [
                'id_radiografia' => $row['id_radiografia'],
                'id_paciente' => $row['id_paciente'],
                'ruta_archivo' => $row['ruta_archivo'],
                'fecha_subida' => $row['fecha_subida'],
                'nombre_paciente' => $row['nombre_paciente'],
                'apellido_paciente' => $row['apellido_paciente']
            ];
            $response['success'] = true;
            $response['message'] = 'Radiografía obtenida correctamente';
        } else {
            throw new Exception('El archivo de radiografía no existe en el servidor');
        }
    } else {
        throw new Exception('No se encontró la radiografía con el ID especificado');
    }
    
    $stmt->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
} finally {
    $conn->close();
}

echo json_encode($response);
?>