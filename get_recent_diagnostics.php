\u003c?php
include "conexion.php";

header('Content-Type: application/json');

try {
    // Obtener los últimos 10 diagnósticos
    $query = "SELECT d.id_diagnostico, d.diagnostico, d.fecha_diagnostico, 
              CONCAT(p.nombre_paciente, ' ', p.apellido_paciente) as paciente_nombre
              FROM diagnosticos d
              INNER JOIN pacientes p ON d.id_paciente = p.id_paciente
              ORDER BY d.fecha_diagnostico DESC
              LIMIT 10";
    
    $result = mysqli_query($conn, $query);
    
    $diagnostics = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $diagnostics[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'diagnostics' => $diagnostics
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener diagnósticos recientes: ' . $e->getMessage(),
        'diagnostics' => []
    ]);
}
?\u003e
