<?php
include "conexion.php";

header('Content-Type: application/json');

try {
    // Consulta para obtener las citas con información básica del paciente
    $sql = "SELECT c.id_cita, c.fecha_hora_cita, c.motivo_cita, c.duracion_minutos, 
                   p.nombre_paciente, p.apellido_paciente, c.id_estado_cita
            FROM citas c
            JOIN paciente p ON c.id_paciente = p.id_paciente";
    
    $result = $conn->query($sql);
    $events = [];

    // Colores para los estados de cita (ejemplo)
    $colors = [
        1 => '#3b82f6', // Pendiente - Azul
        2 => '#10b981', // Confirmada - Verde
        3 => '#ef4444', // Cancelada - Rojo
        4 => '#f59e0b', // En curso - Naranja
    ];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $start = $row['fecha_hora_cita'];
            $duration = $row['duracion_minutos'] ?: 60;
            $end = date('Y-m-d\TH:i:s', strtotime($start . " + $duration minutes"));
            
            // Asegurar formato ISO8601 para FullCalendar
            $startISO = date('Y-m-d\TH:i:s', strtotime($start));
            
            $events[] = [
                'id' => $row['id_cita'],
                'title' => $row['nombre_paciente'] . ' ' . $row['apellido_paciente'],
                'start' => $startISO,
                'end' => $end,
                'backgroundColor' => $colors[$row['id_estado_cita']] ?? '#3b82f6',
                'borderColor' => 'transparent',
                'extendedProps' => [
                    'paciente' => $row['nombre_paciente'] . ' ' . $row['apellido_paciente'],
                    'motivo' => $row['motivo_cita'],
                    'estado' => $row['id_estado_cita']
                ]
            ];
        }
    }

    echo json_encode($events);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
