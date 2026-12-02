\u003c?php
include "conexion.php";

header('Content-Type: application/json');

$period = isset($_GET['period']) ? $_GET['period'] : 'week';

try {
    // Determinar el rango de fechas según el período
    $date_condition = "";
    switch ($period) {
        case 'week':
            $date_condition = "WHERE fecha_diagnostico \u003e= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            $date_format = "%d/%m";
            break;
        case 'month':
            $date_condition = "WHERE fecha_diagnostico \u003e= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
            $date_format = "%d/%m";
            break;
        case 'year':
            $date_condition = "WHERE fecha_diagnostico \u003e= DATE_SUB(CURDATE(), INTERVAL 365 DAY)";
            $date_format = "%b %Y";
            break;
        default:
            $date_condition = "WHERE fecha_diagnostico \u003e= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            $date_format = "%d/%m";
    }
    
    // Obtener datos para el gráfico de línea (diagnósticos por fecha)
    $query_timeline = "SELECT DATE_FORMAT(fecha_diagnostico, '$date_format') as fecha, 
                       COUNT(*) as total
                       FROM diagnosticos
                       $date_condition
                       GROUP BY DATE(fecha_diagnostico)
                       ORDER BY fecha_diagnostico ASC";
    
    $result_timeline = mysqli_query($conn, $query_timeline);
    
    $labels = [];
    $data = [];
    while ($row = mysqli_fetch_assoc($result_timeline)) {
        $labels[] = $row['fecha'];
        $data[] = (int)$row['total'];
    }
    
    // Obtener datos para el gráfico de distribución
    $query_distribution = "SELECT 
        SUM(CASE WHEN LOWER(diagnostico) LIKE '%sin periodontitis%' THEN 1 ELSE 0 END) as sin_periodontitis,
        SUM(CASE WHEN LOWER(diagnostico) LIKE '%leve%' THEN 1 ELSE 0 END) as leve,
        SUM(CASE WHEN LOWER(diagnostico) LIKE '%moderada%' THEN 1 ELSE 0 END) as moderada,
        SUM(CASE WHEN LOWER(diagnostico) LIKE '%severa%' THEN 1 ELSE 0 END) as severa
        FROM diagnosticos
        $date_condition";
    
    $result_distribution = mysqli_query($conn, $query_distribution);
    $distribution_row = mysqli_fetch_assoc($result_distribution);
    
    $distribution = [
        (int)$distribution_row['sin_periodontitis'],
        (int)$distribution_row['leve'],
        (int)$distribution_row['moderada'],
        (int)$distribution_row['severa']
    ];
    
    echo json_encode([
        'success' => true,
        'timeline' => [
            'labels' => $labels,
            'data' => $data
        ],
        'distribution' => $distribution
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener datos de gráficos: ' . $e->getMessage(),
        'timeline' => [
            'labels' => [],
            'data' => []
        ],
        'distribution' => [0, 0, 0, 0]
    ]);
}
?\u003e
