<?php
// ARCHIVO: obtener_todos_pacientes.php
// Guardar este archivo en la misma carpeta que tu index.php

include 'conexion.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Obtener todos los pacientes ordenados por nombre
    // Obtener todos los pacientes ordenados por nombre
    $sql = "SELECT id_paciente, nombre_paciente, apellido_paciente, cedula_paciente, telefono_paciente, fecha_nacimiento, genero 
            FROM paciente 
            ORDER BY nombre_paciente, apellido_paciente 
            LIMIT 100"; // Limitamos a 100 para no sobrecargar
    
    $result = $conn->query($sql);
    
    if ($result) {
        $patients = [];
        
        while ($row = $result->fetch_assoc()) {
            // Calcular edad dinámicamente para compatibilidad
            $edad = '';
            if (!empty($row['fecha_nacimiento'])) {
                try {
                    $fn = new DateTime($row['fecha_nacimiento']);
                    $hoy = new DateTime();
                    $edad = $hoy->diff($fn)->y;
                } catch(Exception $e) { $edad = ''; }
            }
            $row['edad'] = $edad;
            $patients[] = $row;
        }
        
        echo json_encode([
            'success' => true, 
            'patients' => $patients,
            'count' => count($patients)
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error en la consulta: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}

$conn->close();
?>