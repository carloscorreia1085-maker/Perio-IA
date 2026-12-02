<?php
include "conexion.php";

header('Content-Type: application/json');

try {
    $search_term = trim($_GET['search'] ?? '');

    if (!empty($search_term)) {
        $query = "
            SELECT 
                id_paciente,
                nombre_paciente AS nombre,
                apellido_paciente AS apellido,
                cedula_paciente AS cedula,
                fecha_nacimiento,
                genero,
                telefono_paciente AS telefono,
                correo_paciente AS correo,
                fecha_registro,
                diabetes_paciente,
                fumador_paciente,
                alergias_paciente,
                fotografia_paciente,
                CONCAT(nombre_paciente, ' ', apellido_paciente) AS nombre_completo,
                CONCAT('ID: PER-', YEAR(NOW()), '-', LPAD(id_paciente, 3, '0')) AS info_adicional_base
            FROM paciente
            WHERE 
                nombre_paciente LIKE ? OR 
                apellido_paciente LIKE ? OR 
                cedula_paciente LIKE ? OR
                telefono_paciente LIKE ?
            ORDER BY nombre_paciente, apellido_paciente
        ";
        $search_param = "%$search_term%";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssss", $search_param, $search_param, $search_param, $search_param);
    } else {
        $query = "
            SELECT 
                id_paciente,
                nombre_paciente AS nombre,
                apellido_paciente AS apellido,
                cedula_paciente AS cedula,
                fecha_nacimiento,
                genero,
                telefono_paciente AS telefono,
                correo_paciente AS correo,
                fecha_registro,
                diabetes_paciente,
                fumador_paciente,
                alergias_paciente,
                fotografia_paciente,
                CONCAT(nombre_paciente, ' ', apellido_paciente) AS nombre_completo,
                CONCAT('ID: PER-', YEAR(NOW()), '-', LPAD(id_paciente, 3, '0')) AS info_adicional_base
            FROM paciente
            ORDER BY nombre_paciente, apellido_paciente
        ";
        $stmt = $conn->prepare($query);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $pacientes = [];
    while ($row = $result->fetch_assoc()) {
        // Convertir la imagen binaria a base64 si existe
        $foto_base64 = null;
        if (!empty($row['fotografia_paciente'])) {
            $foto_base64 = 'data:image/jpeg;base64,' . base64_encode($row['fotografia_paciente']);
        }

        // Calcular edad
        $edad_str = 'N/A';
        if (!empty($row['fecha_nacimiento'])) {
            try {
                $fn = new DateTime($row['fecha_nacimiento']);
                $hoy = new DateTime();
                $edad_str = $hoy->diff($fn)->y;
            } catch (Exception $e) { $edad_str = 'N/A'; }
        }

        // Información adicional reconstruida
        $info_adicional = $row['info_adicional_base'] . ' | ' . $edad_str . ' años';

        $pacientes[] = [
            'id' => $row['id_paciente'],
            'nombre' => $row['nombre'],
            'apellido' => $row['apellido'],
            'cedula' => $row['cedula'],
            'edad' => $edad_str,
            'fecha_nacimiento' => $row['fecha_nacimiento'],
            'genero' => $row['genero'],
            'telefono' => $row['telefono'],
            'correo' => $row['correo'],
            'fecha_registro' => $row['fecha_registro'],
            'diabetes_paciente' => $row['diabetes_paciente'],
            'fumador_paciente' => $row['fumador_paciente'],
            'alergias_paciente' => $row['alergias_paciente'],
            'foto_base64' => $foto_base64,
            'nombre_completo' => $row['nombre_completo'],
            'info_adicional' => $info_adicional
        ];
    }

    echo json_encode([
        'success' => true,
        'pacientes' => $pacientes,
        'total' => count($pacientes),
        'search_term' => $search_term
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener pacientes',
        'error' => $e->getMessage()
    ]);
}
?>