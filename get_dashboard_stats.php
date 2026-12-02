\u003c?php
include "conexion.php";

header('Content-Type: application/json');

try {
    $stats = [];
    
    // Total de pacientes
    $query_pacientes = "SELECT COUNT(*) as total FROM pacientes";
    $result_pacientes = mysqli_query($conn, $query_pacientes);
    $stats['total_pacientes'] = mysqli_fetch_assoc($result_pacientes)['total'];
    
    // Total de diagnósticos
    $query_diagnosticos = "SELECT COUNT(*) as total FROM diagnosticos";
    $result_diagnosticos = mysqli_query($conn, $query_diagnosticos);
    $stats['total_diagnosticos'] = mysqli_fetch_assoc($result_diagnosticos)['total'];
    
    // Total de radiografías
    $query_radiografias = "SELECT COUNT(*) as total FROM radiografias";
    $result_radiografias = mysqli_query($conn, $query_radiografias);
    $stats['total_radiografias'] = mysqli_fetch_assoc($result_radiografias)['total'];
    
    // Total de periodontogramas
    $query_periodontogramas = "SELECT COUNT(*) as total FROM periodontogramas";
    $result_periodontogramas = mysqli_query($conn, $query_periodontogramas);
    $stats['total_periodontogramas'] = mysqli_fetch_assoc($result_periodontogramas)['total'];
    
    echo json_encode([
        'success' => true,
        'stats' => $stats
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
    ]);
}
?\u003e
