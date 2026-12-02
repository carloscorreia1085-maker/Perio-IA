<?php

// Verificar si se recibieron datos del paciente
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "No se proporcionó información del paciente.";
    exit;
}

// Conectar a la base de datos
include "conexion.php";

// Obtener los datos del paciente
// Obtener los datos del paciente
$id = intval($_GET['id']);
$query = $conn->prepare("SELECT * FROM paciente WHERE id_paciente = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    echo "Paciente no encontrado.";
    exit;
}

$paciente = $result->fetch_assoc();

// Calcular edad
$edad_str = 'N/A';
if (!empty($paciente['fecha_nacimiento'])) {
    $fn = new DateTime($paciente['fecha_nacimiento']);
    $hoy = new DateTime();
    $edad_str = $hoy->diff($fn)->y;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Paciente</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="patient-full-details">
        <div class="patient-card">
            <div class="patient-header">
                <h2><?php echo htmlspecialchars($paciente['nombre_paciente'] . " " . $paciente['apellido_paciente']); ?></h2>
            </div>
            <div class="patient-body">
                <div class="patient-avatar">
                    <?php if (!empty($paciente['fotografia_paciente'])): ?>
                        <img src="data:image/jpeg;base64,<?php echo base64_encode($paciente['fotografia_paciente']); ?>" alt="Foto del Paciente">
                    <?php else: ?>
                        <img src="img/doctor-avatar.jpg" alt="Foto del Paciente">
                    <?php endif; ?>
                </div>
                <div class="patient-info">
                    <div class="info-item">
                        <label>Teléfono:</label>
                        <span><?php echo htmlspecialchars($paciente['telefono_paciente']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Cédula:</label>
                        <span><?php echo htmlspecialchars($paciente['cedula_paciente']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Correo:</label>
                        <span><?php echo htmlspecialchars($paciente['correo_paciente']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Fecha Nacimiento:</label>
                        <span><?php echo htmlspecialchars($paciente['fecha_nacimiento']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Edad:</label>
                        <span><?php echo $edad_str; ?> años</span>
                    </div>
                    <div class="info-item">
                        <label>Género:</label>
                        <span><?php echo $paciente['genero'] === 'M' ? 'Masculino' : ($paciente['genero'] === 'F' ? 'Femenino' : $paciente['genero']); ?></span>
                    </div>
                </div>
            </div>
            <div class="patient-footer">
                <button onclick="window.close()">Cerrar</button>
            </div>
        </div>
    </div>
</body>
</html>