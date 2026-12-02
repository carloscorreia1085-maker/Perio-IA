<?php 
include "conexion.php";

// Conteo de Pacientes
$res_pacientes = $conn->query("SELECT COUNT(*) as total FROM paciente");
$count_pacientes = $res_pacientes ? $res_pacientes->fetch_assoc()['total'] : 0;

// Conteo de Radiografías
$res_radios = $conn->query("SELECT COUNT(*) as total FROM radiografia");
$count_radios = $res_radios ? $res_radios->fetch_assoc()['total'] : 0;

// Conteo de Diagnósticos
$res_diagnosticos = $conn->query("SELECT COUNT(*) as total FROM diagnostico");
$count_diagnosticos = $res_diagnosticos ? $res_diagnosticos->fetch_assoc()['total'] : 0;
?>
<?php if (isset($_GET['message']) && isset($_GET['type'])): ?>
    <div class="alert alert-<?php echo htmlspecialchars($_GET['type']); ?>" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 5px; margin: 10px 0;">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($_GET['message']); ?>
    </div>
    <script>
        // Ocultar el mensaje automáticamente después de 5 segundos
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500); // Eliminar después de la transición
            }
        }, 5000);
    </script>
<?php endif; ?>
<?php
// Verificar si hay parámetros en la URL
if (isset($_GET['message']) || isset($_GET['type'])) {
    // Redirigir al index.php limpio
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PerioScan Pro | Sistema de Diagnóstico Periodontal</title>
    <link href="css/style3.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


</head>
<style>
    /* =========================================================
   CALENDARIO — ESTILOS COMPLETOS
========================================================= */

/* --- Mascota Diente --- */
.cal-mascot-wrapper {
    display: flex;
    justify-content: center;
    margin: 18px 0 6px;
}
.cal-mascot {
    position: relative;
    animation: mascotFloat 3s ease-in-out infinite;
}
@keyframes mascotFloat {
    0%, 100% { transform: translateY(0px); }
    50%      { transform: translateY(-7px); }
}
/* --- Mascota Robot (Estilo EVE) --- */
.cal-mascot {
    position: relative;
    width: 120px;
    height: 140px;
    display: flex;
    justify-content: center;
    align-items: center;
    animation: mascotFloat 3s ease-in-out infinite;
}

@keyframes mascotFloat {
    0%, 100% { transform: translateY(0px); }
    50%      { transform: translateY(-10px); }
}

.eve-eye-pulse {
    animation: eyePulse 4s ease-in-out infinite;
}
@keyframes eyePulse {
    0%, 100% { opacity: 0.8; filter: drop-shadow(0 0 2px #00f2fe); }
    50%      { opacity: 1; filter: drop-shadow(0 0 5px #00f2fe); }
}

/* --- Navegación mes --- */
.cal-nav {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 18px;
    margin: 20px 0 14px;
}
.cal-nav-btn {
    background: linear-gradient(135deg, #1a2233, #2a3a50);
    border: 1px solid #3c4962;
    color: #7eb8da;
    width: 38px; height: 38px;
    border-radius: 50%;
    font-size: 16px;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.25s;
}
.cal-nav-btn:hover {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: #fff;
    border-color: transparent;
    box-shadow: 0 3px 12px rgba(0,123,255,0.4);
    transform: scale(1.1);
}
.cal-month-title {
    font-family: 'Poppins', sans-serif;
    font-size: 20px;
    font-weight: 600;
    color: #e8edf2;
    text-transform: capitalize;
    min-width: 180px;
    text-align: center;
}

/* --- Días de la semana --- */
.cal-weekdays {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 4px;
    max-width: 560px;
    margin: 0 auto 6px;
}
.cal-weekdays span {
    text-align: center;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 600;
    color: #7eb8da;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 6px 0;
}

/* --- Cuadrícula de días --- */
.cal-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 5px;
    max-width: 560px;
    margin: 0 auto 24px;
}
.cal-day {
    position: relative;
    aspect-ratio: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: rgba(255,255,255,0.04);
    border: 1px solid transparent;
    cursor: pointer;
    transition: all 0.2s;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 500;
    color: #c8d4df;
}
.cal-day:hover {
    background: rgba(0,123,255,0.12);
    border-color: rgba(0,123,255,0.35);
    color: #fff;
}
.cal-day.empty {
    cursor: default;
    background: transparent;
}
.cal-day.empty:hover {
    background: transparent;
    border-color: transparent;
}
.cal-day.today {
    background: linear-gradient(135deg, rgba(0,123,255,0.22), rgba(0,86,179,0.18));
    border-color: #007bff;
    color: #fff;
    font-weight: 700;
    box-shadow: 0 0 10px rgba(0,123,255,0.25);
}
.cal-day.selected {
    background: linear-gradient(135deg, #007bff, #0056b3);
    border-color: #007bff;
    color: #fff;
    font-weight: 700;
    box-shadow: 0 4px 14px rgba(0,123,255,0.45);
    transform: scale(1.08);
}
.cal-day.other-month {
    color: #4a5568;
}
.cal-day.other-month:hover {
    color: #8a9bb0;
}
/* punto de cita */
.cal-day .cal-dot {
    position: absolute;
    bottom: 5px;
    left: 50%;
    transform: translateX(-50%);
    width: 5px; height: 5px;
    border-radius: 50%;
    background: #2ed573;
    box-shadow: 0 0 5px rgba(46,213,115,0.5);
}

/* --- Sección citas del día --- */
.cal-appointments-section {
    max-width: 560px;
    margin: 0 auto;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px;
    padding: 18px 20px 16px;
}
.cal-appointments-title {
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    font-weight: 600;
    color: #7eb8da;
    margin-bottom: 12px;
}
.cal-appointments-title i {
    margin-right: 8px;
    color: #007bff;
}
.cal-no-appointments {
    color: #6b7a8d;
    font-size: 13px;
    font-style: italic;
    padding: 8px 0;
}
/* tarjeta de cita individual */
.cal-appt-card {
    display: flex;
    align-items: center;
    gap: 14px;
    background: rgba(0,123,255,0.08);
    border: 1px solid rgba(0,123,255,0.2);
    border-radius: 10px;
    padding: 10px 14px;
    margin-bottom: 8px;
    transition: all 0.2s;
}
.cal-appt-card:hover {
    background: rgba(0,123,255,0.14);
    border-color: rgba(0,123,255,0.4);
}
.cal-appt-time {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: #fff;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 700;
    border-radius: 8px;
    padding: 5px 10px;
    white-space: nowrap;
}
.cal-appt-info { flex-grow: 1; }
.cal-appt-info .appt-name {
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 600;
    color: #e8edf2;
}
.cal-appt-info .appt-type {
    font-size: 12px;
    color: #7eb8da;
}
.cal-appt-delete {
    background: none;
    border: none;
    color: #ff4757;
    font-size: 15px;
    cursor: pointer;
    padding: 4px 6px;
    border-radius: 6px;
    transition: background 0.2s;
}
.cal-appt-delete:hover {
    background: rgba(255,71,87,0.15);
}

/* --- Botón Nueva Cita --- */
.cal-add-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    margin-top: 16px;
    padding: 11px;
    background: linear-gradient(135deg, #2ed573, #17a64a);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.25s;
    box-shadow: 0 3px 12px rgba(46,213,115,0.3);
}
.cal-add-btn:hover {
    background: linear-gradient(135deg, #26c65a, #129140);
    transform: translateY(-2px);
    box-shadow: 0 5px 18px rgba(46,213,115,0.45);
}

/* --- Modal Nueva Cita --- */
.cal-modal-overlay {
    position: fixed; inset: 0;
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(6px);
    display: flex; align-items: center; justify-content: center;
    z-index: 20000;
    opacity: 0; visibility: hidden;
    transition: all 0.35s;
}
.cal-modal-overlay.open {
    opacity: 1; visibility: visible;
}
.cal-modal {
    background: linear-gradient(160deg, #1e2d3d, #1a2535);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px;
    padding: 32px 28px 28px;
    width: 90%; max-width: 420px;
    box-shadow: 0 24px 60px rgba(0,0,0,0.45);
    transform: scale(0.88) translateY(20px);
    transition: transform 0.38s cubic-bezier(0.34,1.56,0.64,1), opacity 0.35s;
    opacity: 0;
}
.cal-modal-overlay.open .cal-modal {
    transform: scale(1) translateY(0);
    opacity: 1;
}
.cal-modal-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 22px;
}
.cal-modal-header h4 {
    font-family: 'Poppins', sans-serif;
    font-size: 18px; font-weight: 700;
    color: #e8edf2;
}
.cal-modal-header h4 i { color: #007bff; margin-right: 10px; }
.cal-modal-close {
    background: none; border: none;
    color: #7eb8da; font-size: 20px;
    cursor: pointer; padding: 4px 8px; border-radius: 8px;
    transition: all 0.2s;
}
.cal-modal-close:hover { background: rgba(255,255,255,0.08); color: #fff; }

.cal-modal label {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 13px; font-weight: 600;
    color: #7eb8da;
    margin-bottom: 6px; margin-top: 16px;
}
.cal-modal label:first-of-type { margin-top: 0; }
.cal-modal input, .cal-modal select {
    width: 100%;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 10px;
    padding: 10px 14px;
    color: #e8edf2;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    outline: none;
    transition: border-color 0.25s, box-shadow 0.25s;
}
.cal-modal input:focus, .cal-modal select:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0,123,255,0.2);
}
.cal-modal select option { background: #1e2d3d; color: #e8edf2; }
.cal-modal input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(0.7);
    cursor: pointer;
}

.cal-modal-actions {
    display: flex; gap: 12px; margin-top: 24px;
}
.cal-modal-actions button {
    flex: 1;
    padding: 11px;
    border: none;
    border-radius: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px; font-weight: 600;
    cursor: pointer;
    transition: all 0.25s;
}
.cal-modal-cancel {
    background: rgba(255,255,255,0.07);
    color: #aab8c4;
}
.cal-modal-cancel:hover { background: rgba(255,255,255,0.12); color: #fff; }
.cal-modal-save {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: #fff;
    box-shadow: 0 3px 12px rgba(0,123,255,0.35);
}
.cal-modal-save:hover {
    background: linear-gradient(135deg, #1a8cff, #007bff);
    box-shadow: 0 5px 18px rgba(0,123,255,0.5);
    transform: translateY(-1px);
}
/* --- Estilos para ELIMINAR VER Y DESCARGAR la Galería de Radiografías --- */
.radiography-gallery {
    display: grid;
    /* Crea una cuadrícula responsive: 
        - auto-fill: Tantas columnas como quepan.
        - minmax(280px, 1fr): Cada columna mide mínimo 280px y se expande para ocupar el espacio.
    */
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 32px; /* Espacio entre las tarjetas */
    padding: 1.5rem 0;
}

.radiography-item {
    background-color: #1a2233; /* Fondo de la tarjeta en azul oscuro */
    border: 1px solid #3c4962;
    border-radius: 8px;
    overflow: hidden; 
    min-height: 320px; 
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
}

.radiography-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
}

/* --- Estilos para la Imagen (Thumbnail) --- */
.radiography-thumbnail {
    width: 100%;
    height: 220px; /* Altura fija para todas las imágenes */
    background-color: #f0f2f5;
}

.radiography-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Asegura que la imagen cubra el área sin deformarse */
}

/* --- Estilos para la Información y Botones --- */
.radiography-info {
    padding: 16px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.radiography-info h5 {
    margin-top: 0;
    margin-bottom: 4px;
    font-size: 1rem;
    color: #f0f2f5; /* Texto visible en fondo oscuro */
}

.radiography-info p {
    margin-top: 0;
    margin-bottom: 16px;
    font-size: 0.875rem;
    color: #b8c0cc; /* Texto visible en fondo oscuro */
}

.radiography-actions {
    margin-top: auto;
    display: flex;
    flex-direction: column; /* Apila los botones verticalmente */
    gap: 8px; /* Espacio entre botones */
}

/* --- ESTILO UNIFICADO PARA LOS BOTONES --- */
.radiography-actions .btn {
    display: block !important; /* **CLAVE: Hace que cada botón sea un bloque completo** */
    width: 100% !important; /* **CLAVE: Forzar el 100% del ancho** */
    padding: 10px 12px;
    height: 40px !important; /* **CLAVE: Forzar la misma altura para todos** */
    font-size: 0.9rem;
    font-weight: 600;
    color: #fff !important;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.2s ease, transform 0.2s ease;
    text-align: center;
    text-decoration: none;
}

.radiography-actions .btn:hover {
    transform: scale(1.02);
}

/* Colores específicos para cada botón */
.view-btn,
.download-btn,
.delete-btn {
    width: 100%;
    height: 40px;
    font-size: 0.95rem;
    font-weight: 600;
    border: none;
    border-radius: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    color: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.10);
    transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
    margin: 0 0 8px 0;
    outline: none;
    cursor: pointer;
    text-align: center;
}

.view-btn {
    background-color: #28a745;
}
.view-btn:hover {
    background-color: #218838;
    transform: translateY(-2px) scale(1.04);
}
.download-btn {
    background-color: #007bff;
}
.download-btn:hover {
    background-color: #0056b3;
    transform: translateY(-2px) scale(1.04);
}
.delete-btn {
    background-color: #dc3545;
}
.delete-btn:hover {
    background-color: #c82333;
    transform: translateY(-2px) scale(1.04);
}
* {
   margin: 0;
   padding: 0;
   box-sizing: border-box;
}

.main-content {
   padding-top: 0 !important;
   margin-top: 0 !important;
}

.welcome-section {
   margin-top: 0 !important;
   padding-top: 20px;
}
.view-btn i,
.download-btn i,
.delete-btn i {
    font-size: 1.15rem;
    font-weight: 700;
    margin-right: 6px;
    color: #fff;
}
.app-logo {
   display: flex;
   align-items: center;
   gap: 4px;
}

.app-logo i {
   font-size: 40px;
   color: white;
}

.app-logo h1 {
   margin: 0;
   font-size: 34px;
   font-weight: normal;
   color: white;
   white-space: nowrap;
   line-height: 1.2;
}

.app-logo h1 span {
   font-weight: normal;
}

/* --- UNIQUE PREMIUM NOTIFICATION STYLES (Glassmorphism) --- */
.toast-container {
    position: fixed;
    top: 30px;
    right: 30px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 15px;
    pointer-events: none;
}

.toast-notification {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(12px) saturate(180%);
    -webkit-backdrop-filter: blur(12px) saturate(180%);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.4);
    border-radius: 16px;
    padding: 18px 25px;
    min-width: 350px;
    max-width: 450px;
    display: flex;
    align-items: center;
    gap: 20px;
    color: white;
    transform: translateX(130%);
    transition: all 0.6s cubic-bezier(0.68, -0.6, 0.32, 1.6);
    opacity: 0;
    pointer-events: auto;
    position: relative;
    overflow: hidden;
}

.toast-notification::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 6px;
    height: 100%;
}

.toast-notification.show {
    transform: translateX(0);
    opacity: 1;
}

.toast-notification.success::before {
    background: linear-gradient(to bottom, #00f2fe 0%, #4facfe 100%);
}

.toast-notification.error::before {
    background: linear-gradient(to bottom, #ff0844 0%, #ffb199 100%);
}

.toast-icon {
    font-size: 26px;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.15);
}

.toast-notification.success .toast-icon i {
    color: #4facfe;
    text-shadow: 0 0 10px rgba(79, 172, 254, 0.5);
}

.toast-notification.error .toast-icon i {
    color: #ff6b6b;
    text-shadow: 0 0 10px rgba(255, 107, 107, 0.5);
}

.toast-content {
    flex-grow: 1;
}

.toast-title {
    font-weight: 700;
    font-size: 17px;
    margin-bottom: 3px;
    letter-spacing: 0.3px;
    font-family: 'Poppins', sans-serif;
}

.toast-message {
    font-size: 14px;
    opacity: 0.85;
    line-height: 1.4;
    font-family: 'Poppins', sans-serif;
}

.toast-close {
    cursor: pointer;
    font-size: 16px;
    opacity: 0.4;
    transition: all 0.3s;
    padding: 5px;
}

.toast-close:hover {
    opacity: 1;
    transform: rotate(90deg);
}

/* Animations */
@keyframes toastProgress {
    from { width: 100%; }
    to { width: 0%; }
}

.toast-progress {
    position: absolute;
    bottom: 0;
    left: 0;
    height: 3px;
    background: rgba(255, 255, 255, 0.3);
    animation: toastProgress 4s linear forwards;
}

/* --- PREMIUM MODAL DIALOG STYLES --- */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    opacity: 0;
    visibility: hidden;
    transition: all 0.4s ease;
}

.modal-overlay.active {
    opacity: 1;
    visibility: visible;
}

.confirm-modal {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px) saturate(180%);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    border-radius: 24px;
    padding: 35px;
    width: 100%;
    max-width: 450px;
    text-align: center;
    color: white;
    transform: scale(0.8);
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.modal-overlay.active .confirm-modal {
    transform: scale(1);
}

.confirm-icon {
    width: 80px;
    height: 80px;
    background: rgba(255, 71, 87, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    color: #ff4757;
    font-size: 35px;
    box-shadow: 0 0 20px rgba(255, 71, 87, 0.2);
}

.confirm-title {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 15px;
    font-family: 'Poppins', sans-serif;
}

.confirm-message {
    font-size: 16px;
    opacity: 0.85;
    line-height: 1.6;
    margin-bottom: 30px;
    font-family: 'Poppins', sans-serif;
}

.confirm-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
}

.confirm-btn {
    padding: 12px 25px;
    border-radius: 12px;
    border: none;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
}

.btn-no {
    background: rgba(255, 255, 255, 0.1);
    color: white;
}

.btn-no:hover {
    background: rgba(255, 255, 255, 0.2);
}

.btn-yes {
    background: #ff4757;
    color: white;
    box-shadow: 0 4px 15px rgba(255, 71, 87, 0.3);
}

.btn-yes:hover {
    background: #ff6b81;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 71, 87, 0.4);
}

.btn-delete-patient {
    background: #ff4757 !important;
    color: white !important;
    border: none !important;
    padding: 8px 15px !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    transition: all 0.3s ease !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    font-family: 'Poppins', sans-serif !important;
    font-size: 14px !important;
}

.btn-delete-patient:hover {
    background: #ff6b81 !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 12px rgba(255, 71, 87, 0.3) !important;
}

.btn-select-patient {
    background: #2ed573 !important;
    color: white !important;
    border: none !important;
    padding: 8px 15px !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    transition: all 0.3s ease !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    font-family: 'Poppins', sans-serif !important;
    font-size: 14px !important;
}

.btn-select-patient:hover {
    background: #7bed9f !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 12px rgba(46, 213, 115, 0.3) !important;
}

.patient-actions {
    display: flex !important;
    gap: 10px !important;
    margin-top: 10px !important;
}
/* =========================================================
   AJUSTES & SWITCHES
========================================================= */
.settings-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    padding: 10px;
}

.settings-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    padding: 20px;
    transition: transform 0.2s;
}
.settings-card:hover {
    transform: translateY(-2px);
    border-color: rgba(255, 255, 255, 0.2);
}

/* Header de Tarjeta */
.settings-card-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    padding-bottom: 15px;
}
.icon-box {
    width: 45px; height: 45px;
    background: linear-gradient(135deg, #6c5ce7, #a29bfe);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; color: white;
}
.icon-box.color-blue { background: linear-gradient(135deg, #0984e3, #74b9ff); }
.icon-box.color-green { background: linear-gradient(135deg, #00b894, #55efc4); }
.icon-box.color-red { background: linear-gradient(135deg, #d63031, #ff7675); }

.card-title h4 { margin: 0; font-size: 16px; color: #ecf0f1; }
.card-title p { margin: 2px 0 0; font-size: 12px; color: #95a5a6; }

/* Filas de opciones */
.settings-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    font-size: 14px;
    color: #bdc3c7;
}

/* Inputs */
.input-group-settings { margin-bottom: 15px; }
.input-group-settings label { display: block; font-size: 12px; color: #7f8c8d; margin-bottom: 5px; }
.input-group-settings input {
    width: 100%;
    background: rgba(0,0,0,0.2);
    border: 1px solid rgba(255,255,255,0.1);
    padding: 10px;
    border-radius: 8px;
    color: #fff;
    outline: none;
}
.input-group-settings input:focus { border-color: #0984e3; }

/* Botones */
.btn-save-settings {
    width: 100%;
    padding: 10px;
    background: #0984e3;
    border: none;
    border-radius: 8px;
    color: white;
    cursor: pointer;
    font-weight: 600;
}
.btn-outline, .btn-outline-danger {
    width: 100%;
    padding: 10px;
    background: transparent;
    border: 1px solid rgba(255,255,255,0.2);
    color: #bdc3c7;
    border-radius: 8px;
    cursor: pointer;
    margin-bottom: 10px;
    text-align: left;
    padding-left: 15px;
    transition: 0.2s;
}
.btn-outline:hover { background: rgba(255,255,255,0.1); color: white; }
.btn-outline-danger:hover { border-color: #d63031; color: #ff7675; background: rgba(214, 48, 49, 0.1); }

/* --- SWITCH TEMAS (SOL/LUNA) --- */
.switch { position: relative; display: inline-block; width: 60px; height: 30px; }
.switch input { opacity: 0; width: 0; height: 0; }
.slider {
    position: absolute; cursor: pointer;
    top: 0; left: 0; right: 0; bottom: 0;
    background-color: #2c3e50;
    transition: .4s;
    border-radius: 34px;
    border: 1px solid #4a69bd;
}
.slider:before {
    position: absolute; content: "";
    height: 22px; width: 22px;
    left: 4px; bottom: 3px;
    background-color: white;
    transition: .4s;
    border-radius: 50%;
    z-index: 2;
}
/* Iconos dentro del switch */
.sun-icon, .moon-icon {
    position: absolute; top: 50%; transform: translateY(-50%);
    font-size: 14px; transition: opacity 0.3s;
}
.moon-icon { right: 8px; color: #f1c40f; opacity: 1; }
.sun-icon { left: 8px; color: #e67e22; opacity: 0; }

input:checked + .slider { background-color: #87ceeb; border-color: #4facfe; }
input:checked + .slider:before { transform: translateX(30px); background-color: #f1c40f; box-shadow: 0 0 5px #f39c12; }
input:checked + .slider .moon-icon { opacity: 0; }
input:checked + .slider .sun-icon { opacity: 1; }

/* Switch Simple */
.switch-simple { position: relative; display: inline-block; width: 40px; height: 20px; }
.switch-simple input { opacity: 0; width: 0; height: 0; }
.slider-simple {
    position: absolute; cursor: pointer;
    top: 0; left: 0; right: 0; bottom: 0;
    background-color: #576574;
    transition: .4s; border-radius: 20px;
}
.slider-simple:before {
    position: absolute; content: "";
    height: 14px; width: 14px;
    left: 3px; bottom: 3px;
    background-color: white;
    transition: .4s; border-radius: 50%;
}
.switch-simple input:checked + .slider-simple { background-color: #2ecc71; }
.switch-simple input:checked + .slider-simple:before { transform: translateX(20px); }

/* =========================================================
   MODO CLARO (LIGHT MODE)
   Se activa cuando el <body> tiene la clase 'light-mode'
========================================================= */
body.light-mode {
    background-color: #f0f2f5;
    color: #2d3436;
}
/* Sidebar en modo claro */
body.light-mode .sidebar {
    background: #ffffff;
    border-right: 1px solid #dfe6e9;
}
body.light-mode .logo h2 { color: #2d3436; }
body.light-mode .nav-links li a { color: #636e72; }
body.light-mode .nav-links li a:hover, 
body.light-mode .nav-links li.active a {
    background: #e1f5fe; color: #0984e3;
}
/* Contenido principal en modo claro */
body.light-mode .content-panel h3 { color: #2d3436; }
body.light-mode .settings-card,
body.light-mode .cal-appointments-section, 
body.light-mode .panel-body { /* Aplica también a calendarios */
    background: #ffffff;
    border: 1px solid #dfe6e9;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}
body.light-mode .card-title h4 { color: #2d3436; }
body.light-mode .settings-row { color: #636e72; }
body.light-mode .input-group-settings input {
    background: #f1f2f6;
    border-color: #ced6e0;
    color: #2d3436;
}
body.light-mode .btn-outline {
    border-color: #b2bec3; color: #636e72;
}
body.light-mode .btn-outline:hover {
    background: #f1f2f6; color: #2d3436;
}
/* Ajustes específicos calendario modo claro */
body.light-mode .cal-month-title { color: #2d3436; }
body.light-mode .cal-day { color: #636e72; background: #f8f9fa; }
body.light-mode .cal-day:hover { background: #e3f2fd; }
body.light-mode .cal-day.today { background: #e3f2fd; color: #0984e3; font-weight: bold; }
body.light-mode .cal-day.selected { background: #0984e3; color: white; }
body.light-mode .mascot-bubble { background: #fff; border-color: #e67e22; }
/* =========================================================
   SECCIÓN BIENVENIDA (HOME) - ESTILO MODERNIZADO
========================================================= */

.welcome-container {
    padding: 10px 20px 40px;
    max-width: 1000px;
    margin: 0 auto;
}

/* --- Hero Header --- */
.welcome-hero {
    text-align: center;
    margin-bottom: 40px;
    animation: fadeInDown 0.8s ease-out;
}
.welcome-hero h1 {
    font-size: 2.8rem;
    font-weight: 700;
    color: #ecf0f1;
    margin-bottom: 10px;
    letter-spacing: -0.5px;
}
.brand-highlight {
    background: linear-gradient(120deg, #00c6ff, #0072ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.hero-subtitle {
    font-size: 1.1rem;
    color: #95a5a6;
    font-weight: 300;
}

/* --- Tarjeta Principal de IA --- */
.ai-feature-card {
    background: linear-gradient(135deg, rgba(255,255,255,0.05), rgba(255,255,255,0.02));
    border: 1px solid rgba(0, 198, 255, 0.3);
    border-radius: 20px;
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 30px;
    margin-bottom: 40px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    backdrop-filter: blur(5px);
    animation: fadeInUp 0.8s ease-out 0.2s backwards;
}
/* Efecto de brillo de fondo */
.ai-feature-card::before {
    content: '';
    position: absolute;
    top: -50%; left: -50%;
    width: 200%; height: 200%;
    background: radial-gradient(circle, rgba(0,198,255,0.08) 0%, transparent 60%);
    z-index: 0;
    pointer-events: none;
}

/* Icono Animado IA */
.ai-icon-wrapper {
    position: relative;
    width: 80px; height: 80px;
    display: flex; justify-content: center; align-items: center;
    flex-shrink: 0;
    z-index: 1;
}
.ai-brain-icon {
    font-size: 45px;
    color: #00c6ff;
    z-index: 2;
    filter: drop-shadow(0 0 10px rgba(0,198,255,0.6));
}
.ai-pulse-ring {
    position: absolute;
    width: 100%; height: 100%;
    border-radius: 50%;
    border: 2px solid rgba(0, 198, 255, 0.5);
    animation: pulseRing 2s infinite;
}
@keyframes pulseRing {
    0% { transform: scale(0.8); opacity: 1; }
    100% { transform: scale(2); opacity: 0; }
}

/* Contenido IA */
.ai-content { z-index: 1; flex: 1; }
.ai-content h2 {
    color: #fff;
    font-size: 1.5rem;
    margin-bottom: 12px;
    display: flex; align-items: center; gap: 10px;
}
.ai-content p {
    color: #bdc3c7;
    line-height: 1.6;
    margin-bottom: 18px;
    font-size: 0.95rem;
}
.ai-badges { display: flex; gap: 10px; flex-wrap: wrap; }
.badge {
    background: rgba(0, 198, 255, 0.15);
    color: #00c6ff;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    border: 1px solid rgba(0, 198, 255, 0.2);
}

/* --- Grid de Información --- */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    animation: fadeInUp 0.8s ease-out 0.4s backwards;
}

.info-card {
    background: rgba(30, 41, 59, 0.7);
    border: 1px solid rgba(255,255,255,0.05);
    border-radius: 16px;
    padding: 25px;
    transition: transform 0.3s, box-shadow 0.3s;
}
.info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    border-color: rgba(255,255,255,0.15);
}

.card-icon {
    width: 50px; height: 50px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px;
    margin-bottom: 15px;
}
.card-icon.color-red { background: rgba(231, 76, 60, 0.15); color: #e74c3c; }
.card-icon.color-orange { background: rgba(243, 156, 18, 0.15); color: #f39c12; }
.card-icon.color-blue { background: rgba(52, 152, 219, 0.15); color: #3498db; }

.info-card h3 {
    color: #ecf0f1;
    font-size: 1.1rem;
    margin-bottom: 10px;
}
.info-card p {
    color: #95a5a6;
    font-size: 0.9rem;
    line-height: 1.5;
}

/* Animaciones Generales */
@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Ajuste Responsivo para la tarjeta IA */
@media (max-width: 768px) {
    .ai-feature-card {
        flex-direction: column;
        text-align: center;
    }
    .ai-content h2 { justify-content: center; }
    .ai-badges { justify-content: center; }
}

/* --- Stats Grid --- */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
    animation: fadeInUp 0.8s ease-out 0.3s backwards;
}

.stat-card {
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.9));
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 20px;
    padding: 24px;
    display: flex;
    align-items: center;
    gap: 20px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-8px);
    border-color: rgba(0, 198, 255, 0.4);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
}

.stat-card::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 100px;
    height: 100px;
    background: radial-gradient(circle, rgba(0, 198, 255, 0.1) 0%, transparent 70%);
    border-radius: 50%;
}

.stat-icon {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    flex-shrink: 0;
}

.stat-info {
    display: flex;
    flex-direction: column;
}

.stat-value {
    font-size: 1.8rem;
    font-weight: 700;
    color: #fff;
    line-height: 1;
}

.stat-label {
    font-size: 0.85rem;
    color: #94a3b8;
    margin-top: 4px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-icon.patients { background: rgba(59, 130, 246, 0.15); color: #3b82f6; }
.stat-icon.radiographies { background: rgba(168, 85, 247, 0.15); color: #a855f7; }
.stat-icon.diagnoses { background: rgba(16, 185, 129, 0.15); color: #10b981; }

</style>







<body>

    <div class="flash-messages" id="flashMessagesContainer">
        </div>


    <div class="app-container">
        <aside class="app-sidebar">
            <div class="sidebar-header">
<div class="app-logo">
    <i class="fas fa-tooth"></i>
    <h1>Perio<span>Scan</span></h1>
</div>
                <p class="app-subtitle">Sistema Inteligente de Diagnóstico Periodontal</p>
            </div>

<nav class="app-menu">
    <div class="menu-group">
        <h3 class="group-title">DIAGNÓSTICO</h3>
        <!-- Botones Existentes -->
        <button class="menu-btn active" data-panel="dashboard">
            <i class="fas fa-home"></i>
            <span>Inicio</span>
        </button>
        <button class="menu-btn" data-panel="new-patient">
            <i class="fas fa-user-plus"></i>
            <span>Nuevo Paciente</span>
        </button>
        <button class="menu-btn" data-panel="patient-info">
            <i class="fas fa-id-badge"></i>
            <span>Información de Pacientes</span>
        </button>
        <button class="menu-btn" data-panel="diagnosis">
            <i class="fas fa-save"></i>
            <span>Guardar Radiografía</span>
        </button>
        <button class="menu-btn" data-panel="search-radiography">
            <i class="fas fa-search"></i>
            <span>Buscar Radiografía</span>
        </button>
        <button class="menu-btn" data-panel="diagnostico_periodontal">
            <i class="fas fa-stethoscope"></i>
            <span>Realizar Diagnóstico</span>
        </button>
        <button class="menu-btn" data-panel="obtener_diagnostico">
            <i class="fas fa-file-medical-alt"></i> <!-- Documento con diagnóstico -->
            <span>Visualizar Diagnóstico</span>
        </button>
        <button class="menu-btn" data-panel="analyze-radiography">
            <i class="fas fa-brain"></i>
            <span>Analizar Radiografía</span>
        </button>
        <button class="menu-btn" data-panel="modify-patient">
            <i class="fas fa-user-edit"></i>
            <span>Modificar Paciente</span>
        </button>
        <button class="menu-btn" data-panel="periodontograma" onclick="redirectToPeriodontograma()">
            <i class="fas fa-teeth"></i>
            <span>Realizar Periodontograma</span>
        </button>

        <!-- Botones de Periodontograma Nuevos -->
        <button class="menu-btn" data-panel="save-periodontogram">
            <i class="fas fa-save"></i>
            <span>Guardar Periodontograma</span>
        </button>
        <button class="menu-btn" data-panel="view-periodontograms">
            <i class="fas fa-history"></i> <!-- Icono para ver registros históricos -->
            <span>Ver Periodontogramas</span>
        </button>
                           <button class="menu-btn" data-panel="calendar">
                        <i class="fas fa-calendar-check"></i>
                        <span>Calendario</span>
                    </button>
    </div>
</nav>

<script> function redirectToPeriodontograma() {
    window.location.href = 'periodontal-chart-master/index.html';
}</script>
<script>/* =====================================================
   LÓGICA DE AJUSTES Y MODO CLARO/OSCURO
===================================================== */
document.addEventListener('DOMContentLoaded', function() {
    
    const themeToggle = document.getElementById('themeToggle');
    const body = document.body;

    // 1. Revisar si hay una preferencia guardada
    const savedTheme = localStorage.getItem('perioscan_theme');
    
    if (savedTheme === 'light') {
        body.classList.add('light-mode');
        themeToggle.checked = true;
    }

    // 2. Escuchar cambios en el interruptor
    themeToggle.addEventListener('change', function() {
        if (this.checked) {
            body.classList.add('light-mode');
            localStorage.setItem('perioscan_theme', 'light');
        } else {
            body.classList.remove('light-mode');
            localStorage.setItem('perioscan_theme', 'dark');
        }
    });

    // 3. Botón de guardar (Simulación visual)
    const btnSave = document.querySelector('.btn-save-settings');
    if(btnSave) {
        btnSave.addEventListener('click', function() {
            // Animación simple de guardado
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-check"></i> Guardado';
            this.style.background = '#2ecc71'; // Verde
            
            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.background = '#0984e3'; // Azul original
            }, 2000);
        });
    }
}); </script>
<script>
(function(){
    // =====================================================
    // STATE — datos del calendario (simulados en memoria)
    // =====================================================
    // =====================================================
    // STATE & DOM REFS
    // =====================================================
    let currentYear  = new Date().getFullYear();
    let currentMonth = new Date().getMonth();          // 0-11
    let selectedDate = null;                            // Date seleccionada
    let appointments = {};

    let calGrid, calMonthTitle, calPrevBtn, calNextBtn;
    let calAppointmentsList, calAppointmentsTitle, calAddBtn;

    // Agregar una cita de ejemplo para HOY automáticamente
    (function(){
        const h = new Date();
        const k = h.getFullYear()+'-'+String(h.getMonth()+1).padStart(2,'0')+'-'+String(h.getDate()).padStart(2,'0');
        if(!appointments[k]) appointments[k] = [];
        appointments[k].push({ id: Date.now(), name:'María López', time:'09:00', type:'Revisión general' });
    })();

    // =====================================================
    // UTILIDADES
    // =====================================================
    const meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio',
                   'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];

    function dateKey(y,m,d){
        return y+'-'+String(m+1).padStart(2,'0')+'-'+String(d).padStart(2,'0');
    }
    function daysInMonth(y,m){ return new Date(y, m+1, 0).getDate(); }
    function firstDayOfMonth(y,m){
        let d = new Date(y, m, 1).getDay();
        return (d === 0) ? 6 : d - 1;
    }

    // =====================================================
    // RENDERIZAR CALENDARIO
    // =====================================================
    function renderCalendar(){
        if(!calGrid) return;
        calGrid.innerHTML = '';
        calMonthTitle.textContent = meses[currentMonth] + ' ' + currentYear;

        const totalDays   = daysInMonth(currentYear, currentMonth);
        const startOffset = firstDayOfMonth(currentYear, currentMonth);
        const today       = new Date();

        const prevMonthDays = daysInMonth(currentYear, currentMonth - 1);
        for(let i = startOffset - 1; i >= 0; i--){
            const div = document.createElement('div');
            div.className = 'cal-day empty other-month';
            div.textContent = prevMonthDays - i;
            calGrid.appendChild(div);
        }

        for(let d = 1; d <= totalDays; d++){
            const div = document.createElement('div');
            div.className = 'cal-day';
            div.textContent = d;

            const isToday = (d === today.getDate() && currentMonth === today.getMonth() && currentYear === today.getFullYear());
            if(isToday) div.classList.add('today');

            const selD = selectedDate;
            if(selD && selD.getDate()===d && selD.getMonth()===currentMonth && selD.getFullYear()===currentYear){
                div.classList.add('selected');
            }

            const key = dateKey(currentYear, currentMonth, d);
            if(appointments[key] && appointments[key].length > 0){
                const dot = document.createElement('div');
                dot.className = 'cal-dot';
                div.appendChild(dot);
            }

            div.addEventListener('click', function(){
                selectedDate = new Date(currentYear, currentMonth, d);
                renderCalendar();
                renderAppointments();
            });

            calGrid.appendChild(div);
        }

        const totalCells = startOffset + totalDays;
        const remaining  = (7 - (totalCells % 7)) % 7;
        for(let i = 1; i <= remaining; i++){
            const div = document.createElement('div');
            div.className = 'cal-day empty other-month';
            div.textContent = i;
            calGrid.appendChild(div);
        }
    }

    // =====================================================
    // RENDERIZAR CITAS
    // =====================================================
    function renderAppointments(){
        if(!calAppointmentsList) return;
        if(!selectedDate){
            calAppointmentsList.innerHTML = '<p class="cal-no-appointments">Selecciona un día.</p>';
            calAppointmentsTitle.innerHTML = '<i class="fas fa-list-alt"></i> Citas del día';
            return;
        }
        const key   = dateKey(selectedDate.getFullYear(), selectedDate.getMonth(), selectedDate.getDate());
        const list  = appointments[key] || [];
        const label = selectedDate.getDate() + ' de ' + meses[selectedDate.getMonth()];
        calAppointmentsTitle.innerHTML = '<i class="fas fa-list-alt"></i> Citas — ' + label;

        if(list.length === 0){
            calAppointmentsList.innerHTML = '<p class="cal-no-appointments">No hay citas este día.</p>';
            return;
        }

        list.sort(function(a,b){ return a.time.localeCompare(b.time); });

        let html = '';
        list.forEach(function(appt){
            html += `
                <div class="cal-appt-card">
                    <span class="cal-appt-time">${appt.time}</span>
                    <div class="cal-appt-info">
                        <div class="appt-name">${appt.name}</div>
                        <div class="appt-type">${appt.type}</div>
                    </div>
                    <button class="cal-appt-delete" data-id="${appt.id}" title="Eliminar cita">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>`;
        });
        calAppointmentsList.innerHTML = html;

        calAppointmentsList.querySelectorAll('.cal-appt-delete').forEach(function(btn){
            btn.addEventListener('click', function(){
                const id = Number(this.dataset.id);
                appointments[key] = appointments[key].filter(function(a){ return a.id !== id; });
                if(appointments[key].length === 0) delete appointments[key];
                renderCalendar();
                renderAppointments();
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        calGrid             = document.getElementById('calGrid');
        calMonthTitle       = document.getElementById('calMonthTitle');
        calPrevBtn          = document.getElementById('calPrevBtn');
        calNextBtn          = document.getElementById('calNextBtn');
        calAppointmentsList = document.getElementById('calAppointmentsList');
        calAppointmentsTitle = document.getElementById('calAppointmentsTitle');
        calAddBtn           = document.getElementById('calAddBtn');

        if(!calGrid) return; // Si no hay calendario, no inicializar nada

        // NAVEGACIÓN MES
        calPrevBtn.addEventListener('click', function(){
            currentMonth--;
            if(currentMonth < 0){ currentMonth = 11; currentYear--; }
            renderCalendar();
        });
        calNextBtn.addEventListener('click', function(){
            currentMonth++;
            if(currentMonth > 11){ currentMonth = 0; currentYear++; }
            renderCalendar();
        });

        // MODAL — CREACIÓN DINÁMICA
        const modalOverlay = document.createElement('div');
        modalOverlay.className = 'cal-modal-overlay';
        modalOverlay.id = 'calModalOverlay';
        modalOverlay.innerHTML = `
            <div class="cal-modal">
                <div class="cal-modal-header">
                    <h4><i class="fas fa-calendar-plus"></i> Nueva Cita</h4>
                    <button class="cal-modal-close" id="calModalClose"><i class="fas fa-times"></i></button>
                </div>
                <label>Nombre del Paciente</label>
                <input type="text" id="calInputName" placeholder="Ej: Juan Pérez">
                <label>Fecha</label>
                <input type="date" id="calInputDate">
                <label>Hora</label>
                <input type="time" id="calInputTime" value="09:00">
                <label>Tipo de Cita</label>
                <select id="calInputType">
                    <option value="Revisión general">Revisión general</option>
                    <option value="Limpieza dental">Limpieza dental</option>
                    <option value="Tratamiento periodontal">Tratamiento periodontal</option>
                    <option value="Diagnóstico">Diagnóstico</option>
                    <option value="Seguimiento">Seguimiento</option>
                    <option value="Urgencia">Urgencia</option>
                </select>
                <div class="cal-modal-actions">
                    <button class="cal-modal-cancel" id="calModalCancel">Cancelar</button>
                    <button class="cal-modal-save"   id="calModalSave">Guardar Cita</button>
                </div>
            </div>`;
        document.body.appendChild(modalOverlay);

        const calInputName  = document.getElementById('calInputName');
        const calInputDate  = document.getElementById('calInputDate');
        const calInputTime  = document.getElementById('calInputTime');
        const calInputType  = document.getElementById('calInputType');
        const calModalClose = document.getElementById('calModalClose');
        const calModalCancel= document.getElementById('calModalCancel');
        const calModalSave  = document.getElementById('calModalSave');

        function openModal(){
            if(selectedDate){
                calInputDate.value = dateKey(selectedDate.getFullYear(), selectedDate.getMonth(), selectedDate.getDate());
            } else {
                const h = new Date();
                calInputDate.value = dateKey(h.getFullYear(), h.getMonth(), h.getDate());
            }
            calInputName.value = '';
            calInputTime.value = '09:00';
            modalOverlay.classList.add('open');
            setTimeout(function(){ calInputName.focus(); }, 250);
        }
        function closeModal(){ modalOverlay.classList.remove('open'); }

        calAddBtn.addEventListener('click', openModal);
        calModalClose.addEventListener('click', closeModal);
        calModalCancel.addEventListener('click', closeModal);
        modalOverlay.addEventListener('click', function(e){ if(e.target === modalOverlay) closeModal(); });

        calModalSave.addEventListener('click', function(){
            const name = calInputName.value.trim();
            const date = calInputDate.value;
            const time = calInputTime.value;
            const type = calInputType.value;
            if(!name){ calInputName.style.borderColor='#ff4757'; calInputName.focus(); return; }
            if(!date){ calInputDate.style.borderColor='#ff4757'; calInputDate.focus(); return; }
            calInputName.style.borderColor = '';
            calInputDate.style.borderColor = '';
            if(!appointments[date]) appointments[date] = [];
            appointments[date].push({ id: Date.now(), name: name, time: time, type: type });
            if(selectedDate){
                const selKey = dateKey(selectedDate.getFullYear(), selectedDate.getMonth(), selectedDate.getDate());
                if(selKey === date) renderAppointments();
            }
            renderCalendar();
            closeModal();
        });

        // INIT & RENDER
        // Función para detectar cambios de panel y renderizar
        function checkPanelAndRender() {
            const calPanel = document.getElementById('calendar');
            if(calPanel && calPanel.classList.contains('active')){
                renderCalendar();
                renderAppointments();
            }
        }

        renderCalendar();
        renderAppointments();
        
        // Escuchar clicks en el menú para forzar el renderizado
        document.querySelectorAll('.menu-btn, [data-panel]').forEach(btn => {
            btn.addEventListener('click', () => {
                setTimeout(checkPanelAndRender, 50);
                setTimeout(checkPanelAndRender, 300);
            });
        });
    });
})();
</script>

 


            </nav>


        </aside>

        <main class="app-main">


            <div class="content-area" id="contentArea">
 <section class="content-panel" id="settings">
    <div class="panel-header">
        <h3><i class="fas fa-cogs"></i> Configuración del Sistema</h3>
    </div>
    <div class="panel-body settings-container">
        
        <div class="settings-card">
            <div class="settings-card-header">
                <div class="icon-box"><i class="fas fa-palette"></i></div>
                <div class="card-title">
                    <h4>Apariencia</h4>
                    <p>Personaliza la interfaz visual</p>
                </div>
            </div>
            <div class="settings-row">
                <span>Modo Claro / Oscuro</span>
                <label class="switch">
                    <input type="checkbox" id="themeToggle">
                    <span class="slider round">
                        <i class="fas fa-sun sun-icon"></i>
                        <i class="fas fa-moon moon-icon"></i>
                    </span>
                </label>
            </div>
        </div>

        <div class="settings-card" id="doctorSettingsCard">
            <div class="settings-card-header">
                <div class="icon-box color-blue"><i class="fas fa-user-md"></i></div>
                <div class="card-title">
                    <h4>Datos del Especialista</h4>
                    <p>Configura tu identidad profesional</p>
                </div>
            </div>
            <div class="input-group-settings">
                <label>Nombre del Doctor(a)</label>
                <input type="text" id="inputDoctorName" placeholder="Ej: Dr. Carlos Méndez" value="">
            </div>
            <div class="input-group-settings">
                <label>Especialidad / Título</label>
                <input type="text" id="inputDoctorRole" placeholder="Ej: Periodoncista" value="">
            </div>
            <div class="input-group-settings">
                <label>Nombre de la Clínica (PDF)</label>
                <input type="text" id="inputClinicName" placeholder="Clínica Dental..." value="Clínica Dental Especializada">
            </div>
            <button class="btn-save-settings" id="btnSaveDoctorInfo"><i class="fas fa-save"></i> Guardar Cambios</button>
        </div>

        <div class="settings-card">
            <div class="settings-card-header">
                <div class="icon-box color-green"><i class="fas fa-sliders-h"></i></div>
                <div class="card-title">
                    <h4>Preferencias</h4>
                    <p>Comportamiento general de la app</p>
                </div>
            </div>
            <div class="settings-row">
                <span>Auto-guardado en Periodontograma</span>
                <label class="switch-simple">
                    <input type="checkbox" checked>
                    <span class="slider-simple"></span>
                </label>
            </div>
            <div class="settings-row">
                <span>Notificaciones de Citas (Email)</span>
                <label class="switch-simple">
                    <input type="checkbox">
                    <span class="slider-simple"></span>
                </label>
            </div>
             <div class="settings-row">
                <span>Sonidos de Confirmación</span>
                <label class="switch-simple">
                    <input type="checkbox" checked>
                    <span class="slider-simple"></span>
                </label>
            </div>
        </div>

        <div class="settings-card danger-zone">
            <div class="settings-card-header">
                <div class="icon-box color-red"><i class="fas fa-database"></i></div>
                <div class="card-title">
                    <h4>Zona de Datos</h4>
                    <p>Copias de seguridad y reseteo</p>
                </div>
            </div>
            <div class="settings-actions">
                <button class="btn-outline"><i class="fas fa-download"></i> Exportar Base de Datos (JSON)</button>
                <button class="btn-outline-danger"><i class="fas fa-trash-alt"></i> Borrar Caché Local</button>
            </div>
        </div>

    </div>
</section>
            <!-- Reemplaza la sección de guardar periodontograma por este bloque mejorado -->
<section class="content-panel" id="save-periodontogram">
    <div class="panel-header">
        <h3><i class="fas fa-file-pdf"></i> Guardar Periodontograma</h3>
    </div>
    <div class="panel-body">
        <div class="diagnosis-steps">
            <!-- Paso 1: Seleccionar Paciente -->
            <div class="step active" id="periodontogramStep1">
                <div class="step-header">
                    <span class="step-number">1</span>
                    <h4>Seleccionar Paciente</h4>
                </div>
                <div class="step-content">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="periodontogramPatientSearch" placeholder="Buscar paciente...">
                    </div>
                    <div class="patient-list" id="periodontogramPatientList"></div>
                    <div class="step-actions">
                        <button class="btn btn-next" id="periodontogramStep1NextBtn" disabled>
                            Siguiente <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
            <!-- Paso 2: Subir Periodontograma PDF -->
            <div class="step" id="periodontogramStep2">
                <div class="step-header">
                    <span class="step-number">2</span>
                    <h4>Subir Periodontograma (PDF)</h4>
                </div>
                <div class="step-content">
                    <div class="upload-section">
                        <div class="upload-area" id="fileUploadArea">
                            <div class="upload-icon">
                                <i class="fas fa-file-upload"></i>
                            </div>
                            <h5>Arrastra tu archivo PDF aquí</h5>
                            <p>o haz clic para seleccionar un archivo</p>
                            <small>Solo se aceptan archivos PDF (máx. 10MB)</small>
                            <input type="file" id="periodontogramFileInput" accept="application/pdf" style="display:none;">
                        </div>
                        <div class="selected-file-info" id="selectedFileInfo" style="display:none;">
                            <i class="fas fa-file-pdf" style="font-size:32px;color:#dc3545;"></i>
                            <div>
                                <span id="fileName"></span>
                                <span id="fileSize" style="margin-left:10px;color:#6c757d;"></span>
                            </div>
                            <button class="btn btn-danger btn-sm" id="removeFileBtn" style="margin-left:auto;">
                                <i class="fas fa-times"></i> Quitar archivo
                            </button>
                        </div>
                    </div>
                    <div id="successMessage" class="alert alert-success" style="display:none;margin-top:18px;">
                        <i class="fas fa-check-circle"></i> <span id="successText"></span>
                    </div>
                    <div id="errorMessage" class="alert alert-error" style="display:none;margin-top:18px;">
                        <i class="fas fa-exclamation-circle"></i> <span id="errorText"></span>
                    </div>
                    <div class="step-actions" style="margin-top:24px;">
                        <button class="btn btn-prev" id="periodontogramPrevBtn">
                            <i class="fas fa-arrow-left"></i> Anterior
                        </button>
                        <button class="btn btn-primary" id="uploadBtn" disabled>
                            <i class="fas fa-upload"></i> Guardar Periodontograma
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
/* Mejoras visuales para guardar periodontograma */
#save-periodontogram .panel-body {
    background: #232b3e;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.10);
    padding: 32px 24px;
}
.upload-section {
    margin: 0 auto;
    max-width: 520px;
}
.upload-area {
    border: 2px dashed #6c757d;
    border-radius: 12px;
    padding: 36px 24px;
    text-align: center;
    background: #1a2233;
    color: #fff;
    cursor: pointer;
    transition: border-color 0.2s, background 0.2s;
}
.upload-area:hover, .upload-area.dragover {
    border-color: #007bff;
    background: #28324a;
}
.upload-icon i {
    font-size: 48px;
    color: #007bff;
    margin-bottom: 12px;
}
.selected-file-info {
    display: flex;
    align-items: center;
    gap: 18px;
    background: #f8f9fa;
    border-radius: 8px;
    padding: 18px;
    margin-top: 18px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
.alert-success {
    background: #d4edda;
    color: #155724;
    border-radius: 6px;
    padding: 12px 18px;
    font-weight: 500;
}
.alert-error {
    background: #f8d7da;
    color: #721c24;
    border-radius: 6px;
    padding: 12px 18px;
    font-weight: 500;
}
.btn[disabled] {
    opacity: 0.7;
    cursor: not-allowed;
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Elementos
    const periodontogramStep1NextBtn = document.getElementById('periodontogramStep1NextBtn');
    const periodontogramPatientList = document.getElementById('periodontogramPatientList');
    const periodontogramPatientSearch = document.getElementById('periodontogramPatientSearch');
    const fileUploadArea = document.getElementById('fileUploadArea');
    const periodontogramFileInput = document.getElementById('periodontogramFileInput');
    const selectedFileInfo = document.getElementById('selectedFileInfo');
    const uploadBtn = document.getElementById('uploadBtn');
    const periodontogramPrevBtn = document.getElementById('periodontogramPrevBtn');
    const successMessage = document.getElementById('successMessage');
    const errorMessage = document.getElementById('errorMessage');
    const successText = document.getElementById('successText');
    const errorText = document.getElementById('errorText');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');

    let selectedPatient = null;
    let selectedFile = null;

    // Buscar pacientes
    async function buscarPacientesPeriodontograma(busqueda = '') {
        periodontogramPatientList.innerHTML = `
            <div class="loading-state">
                <i class="fas fa-spinner fa-spin"></i>
                <span>Cargando pacientes...</span>
            </div>
        `;
        try {
            const response = await fetch(`get_pacientes.php?search=${encodeURIComponent(busqueda)}`);
            const data = await response.json();
            periodontogramPatientList.innerHTML = '';
            periodontogramStep1NextBtn.disabled = true;
            if (!data.success || data.pacientes.length === 0) {
                periodontogramPatientList.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-user-slash"></i>
                        <p>No se encontraron pacientes</p>
                    </div>
                `;
                return;
            }
            data.pacientes.forEach(paciente => {
                const item = document.createElement('div');
                item.className = 'patient-item';
                item.style.cursor = 'pointer';
                item.innerHTML = `
                    <div class="patient-avatar">
                        ${paciente.foto_base64 ? `<img src="${paciente.foto_base64}" alt="${paciente.nombre} ${paciente.apellido}" style="width:40px;height:40px;border-radius:50%;">` : `<i class="fas fa-user"></i>`}
                    </div>
                    <div class="patient-info">
                        <h5>${paciente.nombre} ${paciente.apellido}</h5>
                        <p>Cédula: ${paciente.cedula} | Edad: ${paciente.edad}</p>
                    </div>
                `;
                item.addEventListener('click', function() {
                    document.querySelectorAll('.patient-item').forEach(i => i.classList.remove('selected'));
                    this.classList.add('selected');
                    selectedPatient = paciente;
                    periodontogramStep1NextBtn.disabled = false;
                });
                periodontogramPatientList.appendChild(item);
            });
        } catch (error) {
            periodontogramPatientList.innerHTML = `
                <div class="error-state">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>Error al cargar pacientes</p>
                    <small>${error.message}</small>
                </div>
            `;
        }
    }

    // Búsqueda en tiempo real
    periodontogramPatientSearch.addEventListener('input', function() {
        buscarPacientesPeriodontograma(this.value);
    });

    // Navegación entre pasos
    periodontogramStep1NextBtn.addEventListener('click', function() {
        document.getElementById('periodontogramStep1').classList.remove('active');
        document.getElementById('periodontogramStep2').classList.add('active');
        hideMessages();
    });

    periodontogramPrevBtn.addEventListener('click', function() {
        document.getElementById('periodontogramStep2').classList.remove('active');
        document.getElementById('periodontogramStep1').classList.add('active');
        clearSelectedFile();
        hideMessages();
    });

    // Subida de archivos
    fileUploadArea.addEventListener('click', () => periodontogramFileInput.click());
    fileUploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        fileUploadArea.classList.add('dragover');
    });
    fileUploadArea.addEventListener('dragleave', () => {
        fileUploadArea.classList.remove('dragover');
    });
    fileUploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        fileUploadArea.classList.remove('dragover');
        const files = e.dataTransfer.files;
        if (files.length > 0) handleFileSelection(files[0]);
    });
    periodontogramFileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) handleFileSelection(e.target.files[0]);
    });

    function handleFileSelection(file) {
        hideMessages();
        if (file.type !== 'application/pdf') {
            showError('Solo se aceptan archivos PDF');
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            showError('El archivo no puede superar los 10MB');
            return;
        }
        selectedFile = file;
        fileName.textContent = file.name;
        fileSize.textContent = `${(file.size / 1024 / 1024).toFixed(2)} MB`;
        selectedFileInfo.style.display = 'flex';
        fileUploadArea.style.display = 'none';
        uploadBtn.disabled = false;
    }

    function clearSelectedFile() {
        selectedFile = null;
        selectedFileInfo.style.display = 'none';
        fileUploadArea.style.display = 'block';
        uploadBtn.disabled = true;
        periodontogramFileInput.value = '';
        hideMessages();
    }
    document.getElementById('removeFileBtn').addEventListener('click', clearSelectedFile);

    // Subir archivo
// ...dentro del script del panel #save-periodontogram...
uploadBtn.addEventListener('click', async function() {
    successMessage.style.display = 'none';
    errorMessage.style.display = 'none';
    if (!selectedFile || !selectedPatient) return;
    uploadBtn.disabled = true;
    uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subiendo...';
    try {
        const formData = new FormData();
        formData.append('periodontograma', selectedFile);
        formData.append('id_paciente', selectedPatient.id);

        const response = await fetch('upload_periodontograma.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
if (data.success) {
    successText.textContent = 'Periodontograma subido correctamente';
    successMessage.style.display = 'block';
    errorMessage.style.display = 'none';
    clearSelectedFile();
    setTimeout(() => { successMessage.style.display = 'none'; }, 4000);
} else {
            errorText.textContent = data.message || 'Error al guardar el periodontograma';
            errorMessage.style.display = 'block';
            successMessage.style.display = 'none';
        }
    } catch (error) {
        errorText.textContent = 'Error de conexión al servidor';
        errorMessage.style.display = 'block';
        successMessage.style.display = 'none';
    } finally {
        uploadBtn.innerHTML = '<i class="fas fa-upload"></i> Guardar Periodontograma';
        uploadBtn.disabled = true;
    }
});
    function showSuccess(msg) {
        successText.textContent = msg;
        successMessage.style.display = 'block';
        errorMessage.style.display = 'none';
    }
    function showError(msg) {
        errorText.textContent = msg;
        errorMessage.style.display = 'block';
        successMessage.style.display = 'none';
    }
    function hideMessages() {
        successMessage.style.display = 'none';
        errorMessage.style.display = 'none';
    }

    // Cargar pacientes al iniciar
    buscarPacientesPeriodontograma();
});
</script>
<style> /* Mejorar el mensaje de éxito del periodontograma */
#successMessage.alert-success {
    background: #28a745;
    color: #fff !important;
    border-radius: 8px;
    padding: 18px 24px;
    font-size: 1.2em;
    font-weight: bold;
    text-align: center;
    margin-top: 24px;
    box-shadow: 0 2px 12px rgba(40,167,69,0.12);
    letter-spacing: 0.5px;
}
#successMessage .fa-check-circle {
    color: #fff;
    font-size: 1.4em;
    margin-right: 10px;
    vertical-align: middle;
}</style>
                <!-- ...existing code... -->
<!-- Todo tu código existente permanece igual hasta la sección patient-info -->
<!-- 2. Agregar esta nueva sección después de tus paneles existentes -->
 <!-- Agrega esta sección después de tu panel de "Guardar Periodontograma" o donde prefieras -->
<section class="content-panel" id="view-periodontograms">
    <div class="panel-header">
        <h3><i class="fas fa-history"></i> Ver Periodontogramas</h3>
    </div>
    <div class="panel-body">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="periodontogramViewPatientSearch" placeholder="Buscar paciente...">
        </div>
        <div class="patient-list" id="periodontogramViewPatientList"></div>
        <div class="periodontogram-list-container" id="periodontogramListContainer" style="display:none;">
            <h4><i class="fas fa-file-pdf"></i> Periodontogramas del paciente</h4>
            <div class="periodontogram-list" id="periodontogramList"></div>
        </div>
    </div>
</section>
<style>
/* Mejora visual para la lista de periodontogramas */
.periodontogram-list-container {
    margin-top: 32px;
    background: #232b3e;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.12);
}

.periodontogram-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 24px;
    margin-top: 18px;
}

.periodontogram-item {
    background: linear-gradient(135deg, #28324a 0%, #1a2233 100%);
    border-radius: 10px;
    padding: 22px 18px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.10);
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
    border: 1.5px solid #2c364d;
    transition: box-shadow 0.2s, transform 0.2s;
}

.periodontogram-item:hover {
    box-shadow: 0 6px 24px rgba(0,123,255,0.10);
    transform: translateY(-2px) scale(1.02);
    border-color: #007bff;
}

.periodontogram-item .pdf-icon {
    font-size: 38px;
    color: #dc3545;
    margin-bottom: 8px;
}

.periodontogram-item strong {
    color: #fff;
    font-size: 1.08em;
    margin-bottom: 4px;
    letter-spacing: 0.5px;
}

.periodontogram-item p {
    color: #b8c0cc;
    font-size: 0.95em;
    margin: 0 0 2px 0;
}

.periodontogram-actions {
    display: flex;
    gap: 10px;
    margin-top: 10px;
}

.periodontogram-actions .btn {
    border: none;
    border-radius: 6px;
    padding: 8px 18px;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.2s, box-shadow 0.2s;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    gap: 8px;
}

.periodontogram-actions .btn-view {
    background: #17a2b8;
    color: #fff;
}
.periodontogram-actions .btn-view:hover {
    background: #138496;
}

.periodontogram-actions .btn-download {
    background: #28a745;
    color: #fff;
}
.periodontogram-actions .btn-download:hover {
    background: #218838;
}

.periodontogram-actions .btn-delete {
    background: #dc3545;
    color: #fff;
}
.periodontogram-actions .btn-delete:hover {
    background: #c82333;
}

@media (max-width: 768px) {
    .periodontogram-list {
        grid-template-columns: 1fr;
        gap: 14px;
    }
    .periodontogram-item {
        padding: 16px 10px;
    }
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const patientSearch = document.getElementById('periodontogramViewPatientSearch');
    const patientList = document.getElementById('periodontogramViewPatientList');
    const periodontogramListContainer = document.getElementById('periodontogramListContainer');
    const periodontogramList = document.getElementById('periodontogramList');
    let selectedPatient = null;

    // Buscar pacientes
    async function buscarPacientesPeriodontogramaView(busqueda = '') {
        patientList.innerHTML = `
            <div class="loading-state">
                <i class="fas fa-spinner fa-spin"></i>
                <span>Cargando pacientes...</span>
            </div>
        `;
        try {
            const response = await fetch(`get_pacientes.php?search=${encodeURIComponent(busqueda)}`);
            const data = await response.json();
            patientList.innerHTML = '';
            periodontogramListContainer.style.display = 'none';
            if (!data.success || data.pacientes.length === 0) {
                patientList.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-user-slash"></i>
                        <p>No se encontraron pacientes</p>
                    </div>
                `;
                return;
            }
            data.pacientes.forEach(paciente => {
                const item = document.createElement('div');
                item.className = 'patient-item';
                item.style.cursor = 'pointer';
                item.innerHTML = `
                    <div class="patient-avatar">
                        ${paciente.foto_base64 ? `<img src="${paciente.foto_base64}" alt="${paciente.nombre} ${paciente.apellido}" style="width:40px;height:40px;border-radius:50%;">` : `<i class="fas fa-user"></i>`}
                    </div>
                    <div class="patient-info">
                        <h5>${paciente.nombre} ${paciente.apellido}</h5>
                        <p>Cédula: ${paciente.cedula} | Edad: ${paciente.edad}</p>
                    </div>
                `;
                item.addEventListener('click', function() {
                    document.querySelectorAll('.patient-item').forEach(i => i.classList.remove('selected'));
                    this.classList.add('selected');
                    selectedPatient = paciente;
                    cargarPeriodontogramasPaciente(paciente.id);
                });
                patientList.appendChild(item);
            });
        } catch (error) {
            patientList.innerHTML = `
                <div class="error-state">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>Error al cargar pacientes</p>
                    <small>${error.message}</small>
                </div>
            `;
        }
    }

    // Cargar periodontogramas del paciente
    async function cargarPeriodontogramasPaciente(idPaciente) {
        periodontogramListContainer.style.display = 'block';
        periodontogramList.innerHTML = `
            <div class="loading-state">
                <i class="fas fa-spinner fa-spin"></i>
                <span>Cargando periodontogramas...</span>
            </div>
        `;
        try {
            const response = await fetch(`get_periodontogramas.php?id_paciente=${idPaciente}`);
            const data = await response.json();
            periodontogramList.innerHTML = '';
            if (!data.success || !data.periodontogramas || data.periodontogramas.length === 0) {
                periodontogramList.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-file-pdf"></i>
                        <p>No hay periodontogramas para este paciente</p>
                    </div>
                `;
                return;
            }
            data.periodontogramas.forEach(periodontograma => {
                const item = document.createElement('div');
                item.className = 'periodontogram-item';
                item.innerHTML = `
                    <div class="pdf-icon"><i class="fas fa-file-pdf"></i></div>
                    <div>
                        <strong>${periodontograma.nombre_archivo}</strong>
                        <p>Fecha: ${periodontograma.fecha_subida}</p>
                        <p>Tamaño: ${(periodontograma.tamaño_archivo / 1024 / 1024).toFixed(2)} MB</p>
                    </div>
                    <div class="periodontogram-actions">
                        <button class="btn btn-view" onclick="window.open('${periodontograma.ruta_archivo}', '_blank')">
                            <i class="fas fa-eye"></i> Ver
                        </button>
                        <button class="btn btn-download" onclick="descargarPeriodontograma('${periodontograma.ruta_archivo}', '${periodontograma.nombre_archivo}')">
                            <i class="fas fa-download"></i> Descargar
                        </button>
                        <button class="btn btn-delete" onclick="eliminarPeriodontograma(${periodontograma.id}, '${periodontograma.nombre_archivo}', ${idPaciente})">
                            <i class="fas fa-trash-alt"></i> Eliminar
                        </button>
                    </div>
                `;
                periodontogramList.appendChild(item);
            });
        } catch (error) {
            periodontogramList.innerHTML = `
                <div class="error-state">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>Error al cargar periodontogramas</p>
                    <small>${error.message}</small>
                </div>
            `;
        }
    }

    // Descargar periodontograma
    window.descargarPeriodontograma = function(ruta, nombre) {
        const link = document.createElement('a');
        link.href = ruta;
        link.download = nombre;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    };

    // Función para eliminar periodontograma
    window.eliminarPeriodontograma = function(id, nombre, idPaciente) {
        window.showConfirm(
            "¿Eliminar Periodontograma?",
            `Esta acción eliminará permanentemente el archivo "${nombre}". ¿Desea continuar?`,
            async () => {
                await ejecutarEliminacion(id, idPaciente);
            }
        );
    };

    async function ejecutarEliminacion(id, idPaciente) {
        try {
            const response = await fetch('eliminar_periodontograma.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            });
            const data = await response.json();
            
            if (data.success) {
                window.showToast("Periodontograma eliminado correctamente", "success");
                // Recargar la lista de periodontogramas
                cargarPeriodontogramasPaciente(idPaciente);
            } else {
                window.showToast("Error al eliminar: " + data.message, "error");
            }
        } catch (error) {
            console.error('Error:', error);
            window.showToast("Error de conexión al servidor", "error");
        }
    }

    // Búsqueda en tiempo real
    patientSearch.addEventListener('input', function() {
        buscarPacientesPeriodontogramaView(this.value);
    });

    // Cargar pacientes al iniciar
    buscarPacientesPeriodontogramaView();

    // Mostrar el panel al hacer click en el menú
    document.querySelectorAll('.menu-btn[data-panel="view-periodontograms"]').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.content-panel').forEach(panel => panel.classList.remove('active'));
            document.getElementById('view-periodontograms').classList.add('active');
            buscarPacientesPeriodontogramaView();
        });
    });
});
</script>
<section class="content-panel" id="modify-patient">
    <div class="panel-header">
        <h3><i class="fas fa-user-edit"></i> Modificar Datos del Paciente</h3>
        <div class="panel-actions">
        </div>
    </div>

    <div class="panel-body">
        <!-- Notificación de éxito -->
        <div id="modifySuccessNotification" class="alert alert-success" style="display: none; position: relative; margin-bottom: 20px; padding: 15px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px;">
            <i class="fas fa-check-circle"></i>
            Los datos del paciente se actualizaron correctamente
            <button type="button" class="close" onclick="document.getElementById('modifySuccessNotification').style.display='none'" style="position: absolute; right: 15px; top: 15px; background: none; border: none; font-size: 18px; cursor: pointer; color: #155724;">
                &times;
            </button>
        </div>

        <!-- Notificación de error -->
        <div id="modifyErrorNotification" class="alert alert-error" style="display: none; position: relative; margin-bottom: 20px; padding: 15px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px;">
            <i class="fas fa-exclamation-circle"></i>
            <span id="errorMessage">Error al actualizar los datos</span>
            <button type="button" class="close" onclick="document.getElementById('modifyErrorNotification').style.display='none'" style="position: absolute; right: 15px; top: 15px; background: none; border: none; font-size: 18px; cursor: pointer; color: #721c24;">
                &times;
            </button>
        </div>

        <div class="modify-steps">
            <div class="step active" id="modify-step1">
                <div class="step-header">
                    <span class="step-number">1</span>
                    <h4>Seleccionar Paciente a Modificar</h4>
                </div>
                <div class="step-content">
                    <div class="patient-selector">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="modifyPatientSearch" placeholder="Buscar paciente por nombre, apellido o cédula..." oninput="buscarPacientesModificar()">
                        </div>
                        <div class="patient-list" id="modifyPatientList">
                            <div class="loading-state">
                                <i class="fas fa-spinner fa-spin"></i>
                                <span>Cargando lista de pacientes...</span>
                            </div>
                        </div>
                    </div>
                    <div class="step-actions">
                        <button class="btn btn-next" data-next="modify-step2" disabled id="modifyStep1NextBtn">
                            Modificar Datos <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="step" id="modify-step2">
                <div class="step-header">
                    <span class="step-number">2</span>
                    <h4>Modificar Información del Paciente</h4>
                </div>
                <div class="step-content">
                    <form id="modifyPatientForm" class="patient-form" enctype="multipart/form-data">
                        <input type="hidden" id="modify_id_paciente" name="id_paciente">
                        
                        <div class="form-row">
                            <div class="form-group photo-group">
                                <label for="modify_fotografia_paciente">Fotografía</label>
                                <div class="photo-preview" id="modify_photo_preview">
                                    <img id="modify_photo_display" src="" alt="Foto del paciente" style="display: none; max-width: 150px; max-height: 150px; border-radius: 5px;">
                                    <div id="modify_no_photo" style="display: block; text-align: center; padding: 20px; background: #f5f5f5; border-radius: 5px;">
                                        <i class="fas fa-user" style="font-size: 50px; color: #ccc;"></i>
                                        <p>No hay foto disponible</p>
                                    </div>
                                </div>
                                <input type="file" id="modify_fotografia_paciente" name="fotografia_paciente" accept="image/*" onchange="previewModifyPhoto(this)">
                                <small>Formatos aceptados: JPG, PNG, GIF. Tamaño máximo: 2MB</small>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="modify_nombre_paciente">Nombre *</label>
                                <input type="text" id="modify_nombre_paciente" name="nombre_paciente" required>
                            </div>
                            <div class="form-group">
                                <label for="modify_apellido_paciente">Apellido *</label>
                                <input type="text" id="modify_apellido_paciente" name="apellido_paciente" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="modify_cedula_paciente">Cédula *</label>
                                <input type="text" id="modify_cedula_paciente" name="cedula_paciente" required>
                            </div>
                            <div class="form-group">
                                <label for="modify_telefono_paciente">Teléfono</label>
                                <input type="tel" id="modify_telefono_paciente" name="telefono_paciente">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="modify_fecha_nacimiento">Fecha de Nacimiento</label>
                                <input type="date" id="modify_fecha_nacimiento" name="fecha_nacimiento">
                            </div>
                            <div class="form-group">
                                <label for="modify_genero">Género</label>
                                <select id="modify_genero" name="genero">
                                    <option value="">Seleccionar...</option>
                                    <option value="M">Masculino</option>
                                    <option value="F">Femenino</option>
                                   
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="modify_correo_paciente">Correo Electrónico</label>
                            <input type="email" id="modify_correo_paciente" name="correo_paciente">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="modify_diabetes_paciente">¿Tiene Diabetes?</label>
                                <select id="modify_diabetes_paciente" name="diabetes_paciente">
                                    <option value="">Seleccionar...</option>
                                    <option value="Sí">Sí</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="modify_fumador_paciente">Hábitos de Fumador</label>
                                <select id="modify_fumador_paciente" name="fumador_paciente">
                                    <option value="">Seleccionar...</option>
                                    <option value="No fuma">No fuma</option>
                                    <option value="Menos de 10/día">Menos de 10/día</option>
                                    <option value="Más de 10/día">Más de 10/día</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="modify_alergias_paciente">Alergias</label>
                            <textarea id="modify_alergias_paciente" name="alergias_paciente" rows="3" placeholder="Describir alergias conocidas..."></textarea>
                        </div>

                        <div class="step-actions">
                            <button type="button" class="btn btn-secondary" onclick="volverModifyStep1()">
                                <i class="fas fa-arrow-left"></i> Volver
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar Paciente
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<style> .photo-group {
    text-align: center;
}

.photo-preview {
    margin-bottom: 15px;
    border: 1px dashed #ddd;
    padding: 10px;
    border-radius: 5px;
}

.photo-group input[type="file"] {
    margin: 10px 0;
}

.photo-group small {
    display: block;
    color: #666;
    font-size: 12px;
}</style>
<!-- 3. JavaScript para la funcionalidad (agregar al final de tu archivo antes de </body>) -->
<script>
// JavaScript corregido - reemplaza el código anterior
let selectedPatientToModify = null;

// Función para cargar todos los pacientes al inicio
function cargarTodosLosPacientesModificar() {
    const patientList = document.getElementById('modifyPatientList');
    
    patientList.innerHTML = '<div class="loading-state"><i class="fas fa-spinner fa-spin"></i><span>Cargando pacientes...</span></div>';
    
    fetch('obtener_todos_pacientes.php', {
        method: 'GET'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.patients.length > 0) {
            mostrarListaPacientesModificar(data.patients);
        } else {
            patientList.innerHTML = '<div class="no-results"><i class="fas fa-user-slash"></i>No hay pacientes registrados</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        patientList.innerHTML = '<div class="error-state"><i class="fas fa-exclamation-triangle"></i>Error al cargar pacientes</div>';
    });
}
// Función para mostrar la lista de pacientes
function mostrarListaPacientesModificar(patients) {
    const patientList = document.getElementById('modifyPatientList');
    let patientsHTML = '';
    
    patients.forEach(patient => {
        patientsHTML += `
            <div class="patient-item" data-id="${patient.id_paciente}" id="patient-row-${patient.id_paciente}">
                <div class="patient-info">
                    <div class="patient-name">${patient.nombre_paciente} ${patient.apellido_paciente}</div>
                    <div class="patient-details">
                        <span><i class="fas fa-id-card"></i> ${patient.cedula_paciente}</span>
                        ${patient.telefono_paciente ? `<span><i class="fas fa-phone"></i> ${patient.telefono_paciente}</span>` : ''}
                        ${patient.edad ? `<span><i class="fas fa-calendar"></i> ${patient.edad} años</span>` : ''}
                    </div>
                </div>
                <div class="patient-actions">
                    <button class="btn-select-patient" onclick="seleccionarPacienteModificar(${patient.id_paciente})">
                        <i class="fas fa-edit"></i> Seleccionar
                    </button>
                    <button class="btn-delete-patient house-btn" onclick="eliminarPaciente(${patient.id_paciente}, '${patient.nombre_paciente} ${patient.apellido_paciente}')">
                        <i class="fas fa-trash-alt"></i> Eliminar
                    </button>
                </div>
            </div>
        `;
    });
    
    patientList.innerHTML = patientsHTML;
}

// Función para eliminar paciente
window.eliminarPaciente = function(id, nombre) {
    window.showConfirm(
        "¿Eliminar Paciente?",
        `¿Estás seguro de que deseas eliminar al paciente <strong>${nombre}</strong>? Esta acción eliminará permanentemente todos sus diagnósticos, radiografías y periodontogramas.`,
        async () => {
            try {
                const response = await fetch('eliminar_paciente.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id_paciente: id })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    window.showToast("Paciente eliminado correctamente", "success");
                    // Animación de salida y remoción real-time
                    const row = document.getElementById(`patient-row-${id}`);
                    if (row) {
                        row.style.transform = "translateX(50px)";
                        row.style.opacity = "0";
                        setTimeout(() => {
                            row.remove();
                            // Si la lista queda vacía, mostrar mensaje
                            const patientList = document.getElementById('modifyPatientList');
                            if (patientList.children.length === 0) {
                                patientList.innerHTML = '<div class="no-results"><i class="fas fa-user-slash"></i>No hay más pacientes registrados</div>';
                            }
                        }, 500);
                    }
                    
                    // Si el paciente eliminado era el seleccionado para modificar, resetear el formulario
                    if (window.selectedPatientToModify == id) {
                        window.selectedPatientToModify = null;
                        document.getElementById('modifyStep1NextBtn').disabled = true;
                        if (document.getElementById('modify-step2').classList.contains('active')) {
                            volverModifyStep1();
                        }
                    }
                } else {
                    window.showToast("Error al eliminar: " + data.message, "error");
                }
            } catch (error) {
                console.error('Error:', error);
                window.showToast("Error de conexión al servidor", "error");
            }
        }
    );
};

function cargarDatosPacienteCompletos(patientId) {
    return fetch('obtener_paciente_por_id.php?id_paciente=' + patientId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const patient = data.patient;
                
                // Llenar el formulario con los datos actuales
                document.getElementById('modify_id_paciente').value = patient.id_paciente;
                document.getElementById('modify_nombre_paciente').value = patient.nombre_paciente || '';
                document.getElementById('modify_apellido_paciente').value = patient.apellido_paciente || '';
                document.getElementById('modify_cedula_paciente').value = patient.cedula_paciente || '';
                document.getElementById('modify_telefono_paciente').value = patient.telefono_paciente || '';
                document.getElementById('modify_fecha_nacimiento').value = patient.fecha_nacimiento || '';
                document.getElementById('modify_correo_paciente').value = patient.correo_paciente || '';
                document.getElementById('modify_alergias_paciente').value = patient.alergias_paciente || '';
                
                // Usar setTimeout para asegurar que los selects estén listos
                setTimeout(() => {
                    // Asignar género
                    const generoSelect = document.getElementById('modify_genero');
                    if (patient.genero && patient.genero.trim() !== '') {
                        generoSelect.value = patient.genero.trim();
                    } else {
                        generoSelect.value = '';
                    }
                    
                    // Asignar diabetes
                    const diabetesSelect = document.getElementById('modify_diabetes_paciente');
                    if (patient.diabetes_paciente && patient.diabetes_paciente.trim() !== '') {
                        diabetesSelect.value = patient.diabetes_paciente.trim();
                    } else {
                        diabetesSelect.value = '';
                    }
                    
                    // Asignar fumador
// Asignar fumador (Lógica Heurística por Palabras Clave)
                    const fumadorSelect = document.getElementById('modify_fumador_paciente');
                    // DEBUG: Mostrar valor real de la DB
                    console.log("DB Fumador:", patient.fumador_paciente); 
                    // alert("DEBUG: Valor Fumador en DB: " + patient.fumador_paciente); 
                    
                    const valFumadorOriginal = patient.fumador_paciente ? String(patient.fumador_paciente).trim() : '';

                    if (valFumadorOriginal) {
                        // 1. Intentar asignación directa
                        fumadorSelect.value = valFumadorOriginal;

                        // 2. Si falla (value sigue vacío pero data no), buscar por palabras clave
                        if (!fumadorSelect.value || fumadorSelect.selectedIndex <= 0) {
                            const valLower = valFumadorOriginal.toLowerCase();
                            let foundIndex = -1;

                            for (let i = 0; i < fumadorSelect.options.length; i++) {
                                const optText = fumadorSelect.options[i].text.toLowerCase();
                                
                                // Coincidencias específicas por PALABRAS CLAVE ÚNICAS
                                // "No" y "fuma" -> índica "No fuma"
                                if (optText.includes('no') && optText.includes('fuma') && valLower.includes('no')) {
                                    foundIndex = i; break;
                                }
                                // "Menos" -> "Menos de..."
                                if (optText.includes('menos') && valLower.includes('menos')) {
                                    foundIndex = i; break;
                                }
                                // "Mas" o "Más" -> "Más de..."
                                if ((optText.includes('mas') || optText.includes('más')) && 
                                    (valLower.includes('mas') || valLower.includes('más'))) {
                                    foundIndex = i; break;
                                }
                            }

                            if (foundIndex > 0) {
                                fumadorSelect.selectedIndex = foundIndex;
                            } else {
                                // 3. Fallback final: Crear opción visible
                                console.log("Fumador: Creando opción forzada para '" + valFumadorOriginal + "'");
                                const opt = document.createElement('option');
                                opt.value = valFumadorOriginal; // Usar el valor tal cual
                                opt.text = valFumadorOriginal;  // Mostrar tal cual
                                opt.selected = true;
                                fumadorSelect.add(opt);
                                fumadorSelect.value = valFumadorOriginal; 
                            }
                        }
                    } else {
                        fumadorSelect.selectedIndex = 0;
                    }
                }, 100);
                
                // Manejar la foto si existe
                const photoDisplay = document.getElementById('modify_photo_display');
                const noPhoto = document.getElementById('modify_no_photo');
                
                if (patient.foto_base64) {
                    photoDisplay.src = patient.foto_base64;
                    photoDisplay.style.display = 'block';
                    noPhoto.style.display = 'none';
                } else {
                    photoDisplay.style.display = 'none';
                    noPhoto.style.display = 'block';
                }
                
                return true;
            } else {
                mostrarError('Error al cargar los datos del paciente: ' + data.message);
                return false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarError('Error de conexión al cargar datos del paciente');
            return false;
        });
}
// Función para previsualizar la nueva foto
function previewModifyPhoto(input) {
    const photoDisplay = document.getElementById('modify_photo_display');
    const noPhoto = document.getElementById('modify_no_photo');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            photoDisplay.src = e.target.result;
            photoDisplay.style.display = 'block';
            noPhoto.style.display = 'none';
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
// Función para volver al paso 1
function volverModifyStep1() {
    document.getElementById('modify-step2').classList.remove('active');
    document.getElementById('modify-step1').classList.add('active');
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    // Manejar clic en botón siguiente
    document.getElementById('modifyStep1NextBtn').addEventListener('click', function() {
        if (selectedPatientToModify) {
            // Cargar datos completos antes de mostrar el formulario
            cargarDatosPacienteCompletos(selectedPatientToModify).then(success => {
                if (success) {
                    document.getElementById('modify-step1').classList.remove('active');
                    document.getElementById('modify-step2').classList.add('active');
                }
            });
        }
    });
    
    // Manejar envío del formulario
    document.getElementById('modifyPatientForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('actualizar_paciente.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('modifySuccessNotification').style.display = 'block';
                document.getElementById('modifyErrorNotification').style.display = 'none';
                
                // Limpiar formulario y volver al paso 1 después de 2 segundos
                setTimeout(() => {
                    document.getElementById('modifyPatientForm').reset();
                    selectedPatientToModify = null;
                    document.getElementById('modifyStep1NextBtn').disabled = true;
                    document.getElementById('modifyPatientSearch').value = '';
                    
                    // Restablecer la visualización de la foto
                    const photoDisplay = document.getElementById('modify_photo_display');
                    const noPhoto = document.getElementById('modify_no_photo');
                    photoDisplay.style.display = 'none';
                    noPhoto.style.display = 'block';
                    
                    cargarTodosLosPacientesModificar(); // Recargar la lista
                    volverModifyStep1();
                    document.getElementById('modifySuccessNotification').style.display = 'none';
                }, 2000);
            } else {
                document.getElementById('errorMessage').textContent = data.message;
                document.getElementById('modifyErrorNotification').style.display = 'block';
                document.getElementById('modifySuccessNotification').style.display = 'none';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('errorMessage').textContent = 'Error de conexión al servidor';
            document.getElementById('modifyErrorNotification').style.display = 'block';
            document.getElementById('modifySuccessNotification').style.display = 'none';
        });
    });
    
    // Cargar pacientes cuando se hace clic en el menú "Modificar Paciente"
    const modifyPatientMenuBtn = document.querySelector('[data-panel="modify-patient"]');
    if (modifyPatientMenuBtn) {
        modifyPatientMenuBtn.addEventListener('click', function() {
            // Dar tiempo para que se muestre el panel
            setTimeout(() => {
                cargarTodosLosPacientesModificar();
            }, 100);
        });
    }
    
    // Cargar pacientes al cargar la página si el panel está visible
    if (document.getElementById('modify-patient').style.display !== 'none') {
        cargarTodosLosPacientesModificar();
    }
});

function mostrarError(mensaje) {
    document.getElementById('errorMessage').textContent = mensaje;
    document.getElementById('modifyErrorNotification').style.display = 'block';
    document.getElementById('modifySuccessNotification').style.display = 'none';
}
// Función para buscar pacientes (mejorada)
function buscarPacientesModificar() {
    const searchTerm = document.getElementById('modifyPatientSearch').value.trim();
    const patientList = document.getElementById('modifyPatientList');
    
    // Si no hay término de búsqueda, cargar todos los pacientes
    if (searchTerm.length === 0) {
        cargarTodosLosPacientesModificar();
        return;
    }
    
    // Si el término es muy corto, mostrar mensaje
    if (searchTerm.length < 2) {
        patientList.innerHTML = '<div class="no-results">Ingresa al menos 2 caracteres para buscar</div>';
        return;
    }
    
    patientList.innerHTML = '<div class="loading-state"><i class="fas fa-spinner fa-spin"></i><span>Buscando pacientes...</span></div>';
    
    fetch('buscar_pacientes_modificar.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'search=' + encodeURIComponent(searchTerm)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.patients.length > 0) {
            mostrarListaPacientesModificar(data.patients);
        } else {
            patientList.innerHTML = '<div class="no-results"><i class="fas fa-user-slash"></i>No se encontraron pacientes</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        patientList.innerHTML = '<div class="error-state"><i class="fas fa-exclamation-triangle"></i>Error al buscar pacientes</div>';
    });
}

// Función para seleccionar paciente a modificar
function seleccionarPacienteModificar(patientId) {
    // Marcar como seleccionado visualmente
    document.querySelectorAll('#modifyPatientList .patient-item').forEach(item => {
        item.classList.remove('selected');
    });
    
    const selectedItem = document.querySelector(`#modifyPatientList .patient-item[data-id="${patientId}"]`);
    if (selectedItem) {
        selectedItem.classList.add('selected');
    }
    
    // Habilitar botón siguiente
    document.getElementById('modifyStep1NextBtn').disabled = false;
    
    // Guardar el ID del paciente seleccionado
    selectedPatientToModify = patientId;
}

// Función para cargar todos los datos del paciente
// Función eliminada por ser redundante e incorrecta (apuntaba a archivo inexistente)

// Función para volver al paso 1
function volverModifyStep1() {
    document.getElementById('modify-step2').classList.remove('active');
    document.getElementById('modify-step1').classList.add('active');
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    // Manejar clic en botón siguiente
    // Duplicate listener removed to prevent race conditions

    
    // Manejar envío del formulario
    document.getElementById('modifyPatientForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('modificar_paciente.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('modifySuccessNotification').style.display = 'block';
                
                // Limpiar formulario y volver al paso 1
                setTimeout(() => {
                    document.getElementById('modifyPatientForm').reset();
                    selectedPatientToModify = null;
                    document.getElementById('modifyStep1NextBtn').disabled = true;
                    document.getElementById('modifyPatientSearch').value = '';
                    cargarTodosLosPacientesModificar(); // Recargar la lista
                    volverModifyStep1();
                    document.getElementById('modifySuccessNotification').style.display = 'none';
                }, 2000);
            } else {
                document.getElementById('errorMessage').textContent = data.message;
                document.getElementById('modifyErrorNotification').style.display = 'block';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('errorMessage').textContent = 'Error de conexión al servidor';
            document.getElementById('modifyErrorNotification').style.display = 'block';
        });
    });
    
    // Cargar pacientes cuando se hace clic en el menú "Modificar Paciente"
    const modifyPatientMenuBtn = document.querySelector('[data-panel="modify-patient"]');
    if (modifyPatientMenuBtn) {
        modifyPatientMenuBtn.addEventListener('click', function() {
            // Dar tiempo para que se muestre el panel
            setTimeout(() => {
                cargarTodosLosPacientesModificar();
            }, 100);
        });
    }
});

function mostrarError(mensaje) {
    document.getElementById('errorMessage').textContent = mensaje;
    document.getElementById('modifyErrorNotification').style.display = 'block';
}
</script>
<section class="content-panel" id="calendar">
    <div class="panel-header">
        <h3><i class="fas fa-calendar-check"></i> Calendario de Citas</h3>
    </div>
    <div class="panel-body">

        <div class="cal-mascot-wrapper">
            <div class="cal-mascot">
                <svg viewBox="0 0 100 120" width="100" height="120">
                    <defs>
                        <linearGradient id="eveBodyGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%"   stop-color="#ffffff" />
                            <stop offset="100%" stop-color="#e6f4ff" />
                        </linearGradient>
                        <filter id="eveGlow" x="-20%" y="-20%" width="140%" height="140%">
                            <feGaussianBlur stdDeviation="2" result="blur" />
                            <feComposite in="SourceGraphic" in2="blur" operator="over" />
                        </filter>
                    </defs>

                    <!-- Cuerpo de EVA -->
                    <path d="M50,40 
                             C20,40 15,65 15,90 
                             C15,110 30,120 50,120 
                             C70,120 85,110 85,90 
                             C85,65 80,40 50,40 Z" 
                          fill="url(#eveBodyGrad)" 
                          stroke="#d1e8ff" 
                          stroke-width="0.5" />

                    <!-- Cabeza de EVA -->
                    <path d="M50,5 
                             C25,5 20,38 50,38 
                             C80,38 75,5 50,5 Z" 
                          fill="#ffffff" 
                          stroke="#d1e8ff" 
                          stroke-width="0.5" />

                    <!-- Visor Negro -->
                    <path d="M32,15 
                             C25,15 25,32 50,32 
                             C75,32 75,15 68,15 
                             L32,15 Z" 
                          fill="#1a1a1a" />

                    <!-- Ojos Digitales Azules -->
                    <ellipse cx="40" cy="22" rx="4" ry="2.5" fill="#00f2fe" class="eve-eye-pulse" />
                    <ellipse cx="60" cy="22" rx="4" ry="2.5" fill="#00f2fe" class="eve-eye-pulse" />
                    
                    <!-- Brillo en el cuerpo -->
                    <ellipse cx="50" cy="115" rx="20" ry="3" fill="#00f2fe" opacity="0.1" filter="url(#eveGlow)" />
                </svg>
                
            </div>
        </div>

        <div class="cal-nav">
            <button class="cal-nav-btn" id="calPrevBtn"><i class="fas fa-chevron-left"></i></button>
            <h2 class="cal-month-title" id="calMonthTitle">Febrero 2026</h2>
            <button class="cal-nav-btn" id="calNextBtn"><i class="fas fa-chevron-right"></i></button>
        </div>

        <div class="cal-weekdays">
            <span>Lun</span><span>Mar</span><span>Miér</span><span>Juev</span><span>Viern</span><span>Sáb</span><span>Dom</span>
        </div>

        <div class="cal-grid" id="calGrid"></div>

        <div class="cal-appointments-section">
            <h4 class="cal-appointments-title" id="calAppointmentsTitle">
                <i class="fas fa-list-alt"></i> Citas del día
            </h4>
            <div class="cal-appointments-list" id="calAppointmentsList">
                <p class="cal-no-appointments">No hay citas este día.</p>
            </div>
            <button class="cal-add-btn" id="calAddBtn">
                <i class="fas fa-plus"></i> Nueva Cita
            </button>
        </div>
    </div>
</section>
<!-- Nueva sección para Analizar Radiografía -->
<section class="content-panel" id="analyze-radiography">
    <div class="panel-header">
        <h3><i class="fas fa-brain"></i> Analizar Radiografía con IA</h3>
        <div class="panel-actions">
            <button class="btn btn-secondary" data-panel="dashboard">
                <i class="fas fa-times"></i> Cancelar
            </button>
        </div>
    </div>
    
    <div class="panel-body">
        <!-- Paso 1: Seleccionar Imagen -->
        <div class="analysis-step active" id="analysisStep1">
            <div class="step-header">
                <span class="step-number">1</span>
                <h4>Seleccionar Imagen</h4>
            </div>
            <div class="step-content">
                <div class="upload-section">
                    <div class="upload-area" id="uploadArea">
                        <div class="upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <h5>Subir Radiografía para Análisis</h5>
                        <p>Arrastra y suelta una imagen o haz clic para seleccionar</p>
                        <input type="file" id="radiographyFileInput" accept="image/*" style="display: none;">
                        <button class="btn btn-primary" onclick="document.getElementById('radiographyFileInput').click()">
                            <i class="fas fa-folder-open"></i> Seleccionar Archivo
                        </button>
                    </div>
                    <div class="upload-preview" id="uploadPreview" style="display: none;">
                        <div class="preview-image">
                            <img id="previewImg" alt="Vista previa">
                        </div>
                        <div class="preview-info">
                            <p><strong>Archivo:</strong> <span id="fileName"></span></p>
                            <p><strong>Tamaño:</strong> <span id="fileSize"></span></p>
                        </div>
                        <button class="btn btn-danger btn-sm" id="removeUploadBtn">
                            <i class="fas fa-trash"></i> Quitar
                        </button>
                    </div>
                </div>
                
                <div class="step-actions">
                    <button class="btn btn-next" id="analysisStep1NextBtn" disabled>
                        Analizar con IA <i class="fas fa-brain"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Paso 2: Resultados del Análisis -->
        <div class="analysis-step" id="analysisStep2">
            <div class="step-header">
                <span class="step-number">2</span>
                <h4>Resultados del Análisis</h4>
            </div>
            <div class="step-content">
                <!-- Estado de carga del análisis -->
                <div class="analysis-loading" id="analysisLoading">
                    <div class="loading-container">
                        <div class="ai-icon">
                            <i class="fas fa-brain fa-pulse"></i>
                        </div>
                        <h4>Analizando radiografía...</h4>
                        <p>La inteligencia artificial está procesando la imagen</p>
                        <div class="progress-bar">
                            <div class="progress-fill" id="progressFill"></div>
                        </div>
                    </div>
                </div>

                <!-- Resultados del análisis -->
                <div class="analysis-results" id="analysisResults" style="display: none;">
                    <div class="results-container">
                        <div class="results-header">
                            <h4><i class="fas fa-chart-line"></i> Resultados del Análisis</h4>
                            <div class="analysis-status">
                                <span class="status-badge success">
                                    <i class="fas fa-check-circle"></i>
                                    Análisis Completado
                                </span>
                            </div>
                        </div>
                        
                        <div class="results-content">
                            <div class="original-processed-images">
                                <div class="image-comparison">
                                    <div class="image-section">
                                        <h5><i class="fas fa-image"></i> Imagen Original</h5>
                                        <div class="image-container">
                                            <img id="originalImage" alt="Imagen original" style="max-width: 100%;">
                                        </div>
                                    </div>
                                    <div class="image-section">
                                        <h5><i class="fas fa-magic"></i> Análisis con IA</h5>
                                        <div class="image-container">
                                            <img id="processedImage" alt="Imagen procesada" style="max-width: 100%;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="analysis-details">
                                <div class="detail-section">
                                    <h5><i class="fas fa-info-circle"></i> Información del Análisis</h5>
                                    <div class="detail-grid">
                                        <div class="detail-item">
                                            <label>Fecha de Análisis:</label>
                                            <span id="resultAnalysisDate"></span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Tipo de Imagen:</label>
                                            <span>Radiografía Dental</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Modelo de IA:</label>
                                            <span>Perioscan V2.1</span>
                                        </div>
                                        <div class="detail-item">
                                            <label>Precisión:</label>
                                            <span>92,4%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="step-actions">
                            <button class="btn btn-prev" id="analysisStep2PrevBtn">
                                <i class="fas fa-arrow-left"></i> Volver
                            </button>
                            <button class="btn btn-secondary" id="downloadResultBtn">
                                <i class="fas fa-download"></i> Descargar Resultado
                            </button>
                            <button class="btn btn-primary" id="newAnalysisBtn">
                                <i class="fas fa-redo"></i> Nuevo Análisis
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Error del análisis -->
                <div class="analysis-error" id="analysisError" style="display: none;">
                    <div class="error-container">
                        <div class="error-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h4>Error en el Análisis</h4>
                        <p id="errorMessage">No se pudo conectar con el servicio de IA</p>
                        <div class="error-actions">
                            <button class="btn btn-primary" id="retryAnalysisBtn">
                                <i class="fas fa-redo"></i> Reintentar
                            </button>
                            <button class="btn btn-prev" id="backToSelectionBtn">
                                <i class="fas fa-arrow-left"></i> Volver a Selección
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
let uploadedFile = null;

// Inicializar event listeners
document.addEventListener('DOMContentLoaded', function() {
    initializeEventListeners();
});

function initializeEventListeners() {
    // Upload de archivo
    document.getElementById('radiographyFileInput').addEventListener('change', handleFileSelect);
    document.getElementById('removeUploadBtn').addEventListener('click', removeUpload);

    // Drag and drop
    const uploadArea = document.getElementById('uploadArea');
    uploadArea.addEventListener('dragover', handleDragOver);
    uploadArea.addEventListener('drop', handleDrop);

    // Navegación entre pasos
    document.getElementById('analysisStep1NextBtn').addEventListener('click', function() {
        if (uploadedFile) {
            performAIAnalysis();
        }
    });

    document.getElementById('analysisStep2PrevBtn').addEventListener('click', function() {
        showStep(1);
    });

    document.getElementById('newAnalysisBtn').addEventListener('click', function() {
        resetAnalysis();
        showStep(1);
    });

    // Botones de acción
    document.getElementById('downloadResultBtn').addEventListener('click', downloadResult);
    document.getElementById('retryAnalysisBtn').addEventListener('click', performAIAnalysis);
    document.getElementById('backToSelectionBtn').addEventListener('click', function() {
        showStep(1);
    });
}

// Manejo de archivos
function handleFileSelect(event) {
    const file = event.target.files[0];
    if (file) {
        processFile(file);
    }
}

function handleDragOver(event) {
    event.preventDefault();
    event.currentTarget.classList.add('drag-over');
}

function handleDrop(event) {
    event.preventDefault();
    event.currentTarget.classList.remove('drag-over');
    
    const files = event.dataTransfer.files;
    if (files.length > 0) {
        processFile(files[0]);
    }
}

function processFile(file) {
    if (!file.type.startsWith('image/')) {
        alert('Por favor selecciona un archivo de imagen válido');
        return;
    }

    uploadedFile = file;
    
    // Mostrar preview
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('previewImg').src = e.target.result;
        document.getElementById('fileName').textContent = file.name;
        document.getElementById('fileSize').textContent = formatFileSize(file.size);
        document.getElementById('uploadPreview').style.display = 'block';
        document.getElementById('uploadArea').style.display = 'none';
    };
    reader.readAsDataURL(file);
    
    document.getElementById('analysisStep1NextBtn').disabled = false;
}

function removeUpload() {
    uploadedFile = null;
    document.getElementById('uploadPreview').style.display = 'none';
    document.getElementById('uploadArea').style.display = 'block';
    document.getElementById('radiographyFileInput').value = '';
    document.getElementById('analysisStep1NextBtn').disabled = true;
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Navegación entre pasos
function showStep(stepNumber) {
    // Ocultar todos los pasos
    document.querySelectorAll('.analysis-step').forEach(step => {
        step.classList.remove('active');
    });
    
    // Mostrar el paso seleccionado
    document.getElementById(`analysisStep${stepNumber}`).classList.add('active');
}

// Análisis con IA - FUNCIÓN PRINCIPAL QUE FUNCIONA
async function performAIAnalysis() {
    showStep(2);
    document.getElementById('analysisLoading').style.display = 'block';
    document.getElementById('analysisResults').style.display = 'none';
    document.getElementById('analysisError').style.display = 'none';
    
    if (!uploadedFile) {
        showAnalysisError('No se ha seleccionado ninguna imagen');
        return;
    }

    try {
        // Mostrar imagen original mientras se procesa
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('originalImage').src = e.target.result;
        };
        reader.readAsDataURL(uploadedFile);
        //Pokemon tengo que atraparlos a todos
        // Enviar imagen a la API de IA (CÓDIGO QUE FUNCIONA)
        const formData = new FormData();
        formData.append("file", uploadedFile);

        const response = await fetch('https://2aad-34-148-221-60.ngrok-free.app/predict', {
            method: "POST",
            body: formData
        });

        if (!response.ok) {
            throw new Error('Error en la predicción de IA');
        }

        // Recibir resultado como blob
        const blob = await response.blob();
        const resultImageUrl = URL.createObjectURL(blob);
        
        // Mostrar resultados
        showAnalysisResults(resultImageUrl);
        
    } catch (error) {
        console.error('Error en análisis:', error);
        showAnalysisError(error.message || 'No se pudo conectar con el servidor de IA');
    }
}

function showAnalysisResults(resultImageUrl) {
    // Ocultar loading
    document.getElementById('analysisLoading').style.display = 'none';
    
    // Mostrar imagen procesada
    document.getElementById('processedImage').src = resultImageUrl;
    
    // Llenar información
    document.getElementById('resultAnalysisDate').textContent = new Date().toLocaleString();
    
    // Mostrar resultados
    document.getElementById('analysisResults').style.display = 'block';
}

function showAnalysisError(errorMessage) {
    document.getElementById('analysisLoading').style.display = 'none';
    document.getElementById('errorMessage').textContent = errorMessage;
    document.getElementById('analysisError').style.display = 'block';
}

function downloadResult() {
    const processedImage = document.getElementById('processedImage');
    if (!processedImage.src) {
        alert('No hay resultado para descargar');
        return;
    }
    
    const link = document.createElement('a');
    link.download = `analisis_ia_${new Date().getTime()}.png`;
    link.href = processedImage.src;
    link.click();
}

function resetAnalysis() {
    uploadedFile = null;
    document.getElementById('uploadPreview').style.display = 'none';
    document.getElementById('uploadArea').style.display = 'block';
    document.getElementById('radiographyFileInput').value = '';
    document.getElementById('analysisStep1NextBtn').disabled = true;
    document.getElementById('originalImage').src = '';
    document.getElementById('processedImage').src = '';
}
</script>
<style>
/* Estilos específicos para el análisis de radiografías */
.analysis-step {
    display: none;
    animation: fadeInStep 0.5s ease-in-out;
}

.analysis-step.active {
    display: block;
}

@keyframes fadeInStep {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.step-header {
    display: flex;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #e9ecef;
}

.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #007bff, #28a745);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 1rem;
}

.step-content {
    padding: 1rem 0;
}

/* Opciones de radiografía */
.radiography-options {
    margin: 2rem 0;
}

.option-tabs {
    display: flex;
    margin-bottom: 1.5rem;
    border-bottom: 1px solid #dee2e6;
}

.tab-btn {
    background: none;
    border: none;
    padding: 1rem 2rem;
    color: #6c757d;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    transition: all 0.3s ease;
    font-weight: 500;
}

.tab-btn.active {
    color: #007bff;
    border-bottom-color: #007bff;
}

.tab-btn:hover {
    color: #0056b3;
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
}

/* Área de subida de archivos */
.upload-area {
    border: 2px dashed #dee2e6;
    border-radius: 10px;
    padding: 3rem;
    text-align: center;
    background: #f8f9fa;
    transition: all 0.3s ease;
    cursor: pointer;
}

.upload-area:hover {
    border-color: #007bff;
    background: #e3f2fd;
}

.upload-area.dragover {
    border-color: #28a745;
    background: #d4edda;
}

.upload-icon i {
    font-size: 4rem;
    color: #6c757d;
    margin-bottom: 1rem;
}

.upload-preview {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    background: white;
    margin-top: 1rem;
}

.preview-image {
    flex-shrink: 0;
}

.preview-image img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
}

.preview-info {
    flex-grow: 1;
}

/* Radiografías existentes */
.existing-radiographies {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1rem;
    max-height: 400px;
    overflow-y: auto;
}

.existing-radiography-item {
    background: #232b3e !important; /* Fondo oscuro */
    border: 2px solid #3c4962;
    border-radius: 8px;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.3s ease;
}

.existing-radiography-item:hover {
    border-color: #007bff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.15);
}

.existing-radiography-item.selected {
    border-color: #28a745;
    box-shadow: 0 0 0 2px rgba(40, 167, 69, 0.25);
}

.existing-radiography-item img {
    width: 100%;
    height: 150px;
    object-fit: cover;
}

.existing-radiography-info {
    padding: 0.75rem;
}

.existing-radiography-info h6 {
    margin: 0 0 0.5rem 0;
    font-size: 0.9rem;
    color: #495057;
}

.existing-radiography-info p {
    margin: 0;
    font-size: 0.8rem;
    color: #6c757d;
}

/* Estados de carga del análisis */
.analysis-loading {
    text-align: center;
    padding: 3rem 0;
}

.loading-container {
    max-width: 400px;
    margin: 0 auto;
}

.ai-icon i {
    font-size: 5rem;
    color: #007bff;
    margin-bottom: 1.5rem;
}

.progress-bar {
    width: 100%;
    height: 8px;
    background: #e9ecef;
    border-radius: 4px;
    overflow: hidden;
    margin: 2rem 0;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #007bff, #28a745);
    width: 0%;
    transition: width 0.5s ease;
    animation: shimmer 2s infinite;
}

@keyframes shimmer {
    0% { background-position: -200px 0; }
    100% { background-position: calc(200px + 100%) 0; }
}

.loading-steps {
    display: flex;
    justify-content: space-between;
    margin-top: 2rem;
}

.loading-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    color: #6c757d;
    transition: color 0.3s ease;
}

.loading-step.active {
    color: #007bff;
}

.loading-step i {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

/* Resultados del análisis */
.results-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #dee2e6;
}

.status-badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 500;
}

.status-badge.success {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.image-comparison {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-bottom: 2rem;
}

.image-section h5 {
    margin-bottom: 1rem;
    color: #495057;
}

.image-container {
    border: 1px solid #dee2e6;
    border-radius: 8px;
    overflow: hidden;
    background: #f8f9fa;
    height: 300px;
}

.image-container img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.detail-item {
    display: flex;
    flex-direction: column;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 6px;
}

.detail-item label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.25rem;
    font-size: 0.9rem;
}

.detail-item span {
    color: #212529;
}

/* Error del análisis */
.analysis-error {
    text-align: center;
    padding: 3rem 0;
}

.error-container {
    max-width: 400px;
    margin: 0 auto;
}

.error-icon i {
    font-size: 5rem;
    color: #dc3545;
    margin-bottom: 1.5rem;
}

.error-actions {
    margin-top: 2rem;
    display: flex;
    gap: 1rem;
    justify-content: center;
}

/* Responsive */
@media (max-width: 768px) {
    .image-comparison {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .option-tabs {
        flex-direction: column;
    }
    
    .tab-btn {
        padding: 0.75rem 1rem;
        text-align: left;
    }
    
    .existing-radiographies {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    }
    
    .loading-steps {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
}</style>

<script>
// Script para el análisis de radiografías
document.addEventListener('DOMContentLoaded', function() {
    // Configuración de la API
    const API_URL = 'https://2aad-34-148-221-60.ngrok-free.app/predict'; // Cambia esto por tu URL de ngrok
    
    // Elementos del DOM
    const analysisPatientSearch = document.getElementById('analysisPatientSearch');
    const analysisPatientList = document.getElementById('analysisPatientList');
    const analysisStep1NextBtn = document.getElementById('analysisStep1NextBtn');
    const analysisPatientPreview = document.getElementById('analysisPatientPreview');
    const radiographyFileInput = document.getElementById('radiographyFileInput');
    const uploadArea = document.getElementById('uploadArea');
    const uploadPreview = document.getElementById('uploadPreview');
    const previewImg = document.getElementById('previewImg');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const removeUploadBtn = document.getElementById('removeUploadBtn');
    const existingRadiographiesList = document.getElementById('existingRadiographiesList');
    const analysisStep2NextBtn = document.getElementById('analysisStep2NextBtn');
    const analysisLoading = document.getElementById('analysisLoading');
    const analysisResults = document.getElementById('analysisResults');
    const analysisError = document.getElementById('analysisError');
    const progressFill = document.getElementById('progressFill');
    const loadingSteps = document.getElementById('loadingSteps');
    
    // Variables de estado
    let selectedPatientForAnalysis = null;
    let selectedRadiographyFile = null;
    let selectedRadiographyPath = null;
    let isNewUpload = false;
    let currentStep = 1;
    async function buscarPacientes(busqueda = '') {
    const patientList = document.getElementById('patientList');
    const step1NextBtn = document.getElementById('step1NextBtn');

    if (step1NextBtn) step1NextBtn.disabled = true;

    try {
        patientList.innerHTML = `
            <div class="loading-state">
                <i class="fas fa-spinner fa-spin"></i>
                <span>Cargando pacientes...</span>
            </div>
        `;

        const response = await fetch(`get_pacientes.php?search=${encodeURIComponent(busqueda)}`);
        const data = await response.json();

        if (!data.success) throw new Error(data.message || 'Error al obtener los datos');

        patientList.innerHTML = '';

        if (data.pacientes.length === 0) {
            patientList.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-user-slash"></i>
                    <p>No se encontraron pacientes</p>
                    ${busqueda ? `<small>Para: "${busqueda}"</small>` : ''}
                </div>
            `;
            return;
        }

        data.pacientes.forEach(paciente => {
            const patientItem = document.createElement('div');
            patientItem.className = 'patient-item';
            patientItem.dataset.patientId = paciente.id;

            // Determinar qué avatar mostrar (foto o ícono por defecto)
            let avatarHTML = '';
            if (paciente.foto_base64) {
                avatarHTML = `<img src="${paciente.foto_base64}" alt="${paciente.nombre} ${paciente.apellido}" class="patient-avatar-img">`;
            } else {
                avatarHTML = `<i class="fas fa-user"></i>`;
            }

            patientItem.innerHTML = `
                <div class="patient-avatar">
                    ${avatarHTML}
                </div>
                <div class="patient-info">
                    <h5>${paciente.nombre} ${paciente.apellido}</h5>
                    <p>Cedula:${paciente.cedula} || Edad:${paciente.edad}</p>
                </div>
            `;

            patientItem.addEventListener('click', function () {
                document.querySelectorAll('.patient-item').forEach(item => {
                    item.classList.remove('selected');
                });
                this.classList.add('selected');
                if (step1NextBtn) step1NextBtn.disabled = false;

                sessionStorage.setItem('selectedPatient', JSON.stringify(paciente));

                const hiddenPatientId = document.getElementById('hiddenPatientId');
                if (hiddenPatientId) hiddenPatientId.value = paciente.id;
            });

            patientList.appendChild(patientItem);
        });

        const syncStatus = document.createElement('div');
        syncStatus.className = 'sync-status';
        syncStatus.innerHTML = `
            <small>
                <i class="fas fa-check-circle"></i>
                Sincronizado: ${new Date().toLocaleTimeString()}
            </small>
        `;
        patientList.appendChild(syncStatus);

    } catch (error) {
        console.error('Error al obtener pacientes:', error);

        patientList.innerHTML = `
            <div class="error-state">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Error al cargar pacientes</p>
                <small>${error.message}</small>
                <button class="btn-retry" onclick="buscarPacientes('${busqueda}')">
                    <i class="fas fa-sync-alt"></i> Reintentar
                </button>
            </div>
        `;
    }
}
    // Funciones de navegación entre pasos
    function activateAnalysisStep(stepNumber) {
        document.querySelectorAll('.analysis-step').forEach(step => {
            step.classList.remove('active');
        });
        document.getElementById(`analysisStep${stepNumber}`).classList.add('active');
        currentStep = stepNumber;
    }
    
    // Buscar pacientes para análisis
    async function buscarPacientesAnalisis(busqueda = '') {
        analysisPatientList.innerHTML = `
            <div class="loading-state">
                <i class="fas fa-spinner fa-spin"></i>
                <span>Cargando pacientes...</span>
            </div>
        `;
        
        try {
            const response = await fetch(`get_pacientes.php?search=${encodeURIComponent(busqueda)}`);
            const data = await response.json();
            
            if (!data.success) throw new Error(data.message || 'Error al obtener los datos');
            
            analysisPatientList.innerHTML = '';
            analysisStep1NextBtn.disabled = true;
            selectedPatientForAnalysis = null;
            
            if (data.pacientes.length === 0) {
                analysisPatientList.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-user-slash"></i>
                        <p>No se encontraron pacientes</p>
                        ${busqueda ? `<small>Para: "${busqueda}"</small>` : ''}
                    </div>
                `;
                return;
            }
            
            data.pacientes.forEach(paciente => {
                const patientItem = document.createElement('div');
                patientItem.className = 'patient-item';
                patientItem.style.cursor = 'pointer';

                // Determinar qué avatar mostrar (foto o ícono por defecto)
                let avatarHTML = '';
                if (paciente.foto_base64) {
                    avatarHTML = `<img src="${paciente.foto_base64}" alt="${paciente.nombre} ${paciente.apellido}" class="patient-avatar-img">`;
                } else {
                    avatarHTML = `<i class="fas fa-user"></i>`;
                }

                patientItem.innerHTML = `
                    <div class="patient-avatar">
                        ${avatarHTML}
                    </div>
                    <div class="patient-info">
                        <h5>${paciente.nombre} ${paciente.apellido}</h5>
                        <p>Cédula: ${paciente.cedula} | Edad: ${paciente.edad} años</p>
                    </div>
                `;
                
                patientItem.addEventListener('click', function() {
                    document.querySelectorAll('.patient-item').forEach(item => {
                        item.classList.remove('selected');
                    });
                    this.classList.add('selected');
                    selectedPatientForAnalysis = paciente;
                    analysisStep1NextBtn.disabled = false;
                });
                
                analysisPatientList.appendChild(patientItem);
            });
        } catch (error) {
            console.error("Error en buscarPacientesAnalisis:", error);
            analysisPatientList.innerHTML = `
                <div class="error-state">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>Error al cargar pacientes</p>
                    <small>${error.message}</small>
                </div>
            `;
        }
    }
    
    // Cargar radiografías existentes del paciente
async function cargarRadiografiasExistentes(idPaciente) {
    existingRadiographiesList.innerHTML = `
        <div class="loading-state">
            <i class="fas fa-spinner fa-spin"></i>
            <span>Cargando radiografías...</span>
        </div>
    `;

    try {
        // Asegúrate de que idPaciente es un número válido
        if (!idPaciente || isNaN(idPaciente)) {
            existingRadiographiesList.innerHTML = `
                <div class="error-state">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>ID de paciente inválido</p>
                </div>
            `;
            return;
        }

        const response = await fetch(`get_radiografias.php?id_paciente=${idPaciente}`);
        const data = await response.json();

        existingRadiographiesList.innerHTML = '';

        if (!data.success || !Array.isArray(data.radiografias) || data.radiografias.length === 0) {
            existingRadiographiesList.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-x-ray"></i>
                    <p>No hay radiografías guardadas para este paciente</p>
                    <small>Use la pestaña "Subir Nueva" para agregar una radiografía</small>
                </div>
            `;
            return;
        }

        data.radiografias.forEach(radiografia => {
            const radioItem = document.createElement('div');
            radioItem.className = 'existing-radiography-item';
            radioItem.innerHTML = `
                <img src="${radiografia.ruta_archivo}" alt="Radiografía" onerror="this.src='img/placeholder-xray.png'">
                <div class="existing-radiography-info">
                    <h6>Radiografía #${radiografia.id_radiografia}</h6>
                    <p>Fecha: ${radiografia.fecha_subida ? new Date(radiografia.fecha_subida).toLocaleDateString() : 'Sin fecha'}</p>
                </div>
            `;

            radioItem.addEventListener('click', function() {
                document.querySelectorAll('.existing-radiography-item').forEach(item => {
                    item.classList.remove('selected');
                });
                this.classList.add('selected');
                selectedRadiographyPath = radiografia.ruta_archivo;
                selectedRadiographyFile = null;
                isNewUpload = false;
                analysisStep2NextBtn.disabled = false;
            });

            existingRadiographiesList.appendChild(radioItem);
        });
    } catch (error) {
        console.error("Error al cargar radiografías:", error);
        existingRadiographiesList.innerHTML = `
            <div class="error-state">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Error al cargar radiografías</p>
                <small>${error.message}</small>
            </div>
        `;
    }
}
    
    // Manejo de archivos
    function manejarArchivoSeleccionado(archivo) {
        if (!archivo.type.startsWith('image/')) {
            alert('Por favor selecciona un archivo de imagen válido');
            return;
        }
        
        selectedRadiographyFile = archivo;
        selectedRadiographyPath = null;
        isNewUpload = true;
        
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            fileName.textContent = archivo.name;
            fileSize.textContent = (archivo.size / 1024 / 1024).toFixed(2) + ' MB';
            
            uploadArea.style.display = 'none';
            uploadPreview.style.display = 'flex';
            analysisStep2NextBtn.disabled = false;
        };
        reader.readAsDataURL(archivo);
    }
    
    // Simular progreso de carga
    function simularProgreso() {
        let progreso = 0;
        const pasos = document.querySelectorAll('.loading-step');
        
        const intervalo = setInterval(() => {
            progreso += Math.random() * 15;
            if (progreso > 100) {
                progreso = 100;
                clearInterval(intervalo);
            }
            
            progressFill.style.width = progreso + '%';
            
            // Activar pasos según el progreso
            if (progreso > 30) pasos[1]?.classList.add('active');
            if (progreso > 70) pasos[2]?.classList.add('active');
        }, 300);
        
        return intervalo;
    }
    
    // Realizar análisis con IA
    async function realizarAnalisisIA() {
        analysisLoading.style.display = 'block';
        analysisResults.style.display = 'none';
        analysisError.style.display = 'none';
        
        const intervalo = simularProgreso();
        
        try {
            let imagenParaAnalizar;
            
            if (isNewUpload && selectedRadiographyFile) {
                // Usar archivo recién subido
                imagenParaAnalizar = selectedRadiographyFile;
            } else if (selectedRadiographyPath) {
                // Convertir ruta a archivo
                const response = await fetch(selectedRadiographyPath);
                const blob = await response.blob();
                imagenParaAnalizar = new File([blob], 'radiografia.jpg', { type: blob.type });
            } else {
                throw new Error('No se ha seleccionado ninguna imagen para analizar');
            }
            
            // Crear FormData para enviar a la API
            const formData = new FormData();
            formData.append('file', imagenParaAnalizar);
            
            // Enviar a la API de análisis
            const response = await fetch(API_URL, {
                method: 'POST',
                body: formData,
                headers: {
                    'ngrok-skip-browser-warning': 'true' // Para evitar la página de advertencia de ngrok
                }
            });
            
            if (!response.ok) {
                throw new Error(`Error en la API: ${response.status} - ${response.statusText}`);
            }
            
            // Recibir la imagen procesada como blob
            const resultBlob = await response.blob();
            const resultImageUrl = URL.createObjectURL(resultBlob);
            
            clearInterval(intervalo);
            
            // Mostrar resultados
            mostrarResultadosAnalisis(imagenParaAnalizar, resultImageUrl);
            
        } catch (error) {
            clearInterval(intervalo);
            console.error('Error en análisis:', error);
            mostrarErrorAnalisis(error.message);
        }
    }
    
    // Mostrar resultados del análisis
    function mostrarResultadosAnalisis(imagenOriginal, imagenProcesada) {
        analysisLoading.style.display = 'none';
        analysisResults.style.display = 'block';
        analysisError.style.display = 'none';
        
        // Mostrar imagen original
        const originalImg = document.getElementById('originalImage');
        if (isNewUpload) {
            const reader = new FileReader();
            reader.onload = function(e) {
                originalImg.src = e.target.result;
            };
            reader.readAsDataURL(imagenOriginal);
        } else {
            originalImg.src = selectedRadiographyPath;
        }
        
        // Mostrar imagen procesada
        document.getElementById('processedImage').src = imagenProcesada;
        
        // Llenar información del resultado
        document.getElementById('resultPatientName').textContent = 
            `${selectedPatientForAnalysis.nombre} ${selectedPatientForAnalysis.apellido}`;
        document.getElementById('resultAnalysisDate').textContent = 
            new Date().toLocaleDateString('es-ES', {
                year: 'numeric',
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
    }
    
    // Mostrar error del análisis
    function mostrarErrorAnalisis(mensaje) {
        analysisLoading.style.display = 'none';
        analysisResults.style.display = 'none';
        analysisError.style.display = 'block';
        
        document.getElementById('errorMessage').textContent = mensaje;
    }
    
    // Guardar análisis en la base de datos
    async function guardarAnalisis() {
        if (!selectedPatientForAnalysis) {
            alert('Error: No hay paciente seleccionado');
            return;
        }
        
        const saveBtn = document.getElementById('saveAnalysisBtn');
        const originalText = saveBtn.innerHTML;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
        saveBtn.disabled = true;
        
        try {
            let radiographyId = null;
            
            // Si es una nueva subida, primero guardar la radiografía
            if (isNewUpload && selectedRadiographyFile) {
                const formData = new FormData();
                formData.append('radiography', selectedRadiographyFile);
                formData.append('patient_id', selectedPatientForAnalysis.id_paciente);
                formData.append('action', 'save_radiography');
                
                const uploadResponse = await fetch('save_radiography.php', {
                    method: 'POST',
                    body: formData
                });
                
                const uploadData = await uploadResponse.json();
                if (!uploadData.success) {
                    throw new Error(uploadData.message || 'Error al guardar la radiografía');
                }
                
                radiographyId = uploadData.radiography_id;
                selectedRadiographyPath = uploadData.file_path;
            }
            
            // Guardar el análisis con IA
            const analysisData = {
                patient_id: selectedPatientForAnalysis.id_paciente,
                radiography_path: selectedRadiographyPath,
                radiography_id: radiographyId,
                analysis_date: new Date().toISOString(),
                processed_image_url: document.getElementById('processedImage').src
            };
            
            const analysisResponse = await fetch('save_ai_analysis.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(analysisData)
            });
            
            const analysisResult = await analysisResponse.json();
            if (!analysisResult.success) {
                throw new Error(analysisResult.message || 'Error al guardar el análisis');
            }
            
            // Mostrar mensaje de éxito
            showFlashMessage('Análisis guardado exitosamente', 'success');
            
            // Volver al dashboard después de un momento
            setTimeout(() => {
                switchPanel('dashboard');
            }, 2000);
            
        } catch (error) {
            console.error('Error al guardar análisis:', error);
            showFlashMessage('Error al guardar el análisis: ' + error.message, 'danger');
        } finally {
            saveBtn.innerHTML = originalText;
            saveBtn.disabled = false;
        }
    }
    
    // Event listeners
    
    // Búsqueda de pacientes
// ...existing code...
analysisStep1NextBtn.addEventListener('click', function() {
    if (!selectedPatientForAnalysis) return;

    // Mostrar preview del paciente
    analysisPatientPreview.innerHTML = `
        <div class="patient-preview">
            <div class="preview-content">
                <div class="preview-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="preview-info">
                    <h4>${selectedPatientForAnalysis.nombre} ${selectedPatientForAnalysis.apellido}</h4>
                    <p>Cédula: ${selectedPatientForAnalysis.cedula}</p>
                    <p>Edad: ${selectedPatientForAnalysis.edad} años</p>
                </div>
            </div>
        </div>
    `;

    // CORRIGE ESTA LÍNEA:
    const pacienteId = parseInt(selectedPatientForAnalysis.id_paciente || selectedPatientForAnalysis.id, 10);
    cargarRadiografiasExistentes(pacienteId);

    activateAnalysisStep(2);
});
    
    // Navegación entre tabs
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const targetTab = this.dataset.tab;
            
            // Activar tab
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            
            this.classList.add('active');
            document.getElementById(targetTab + 'Tab').classList.add('active');
            
            // Resetear selección
            selectedRadiographyFile = null;
            selectedRadiographyPath = null;
            analysisStep2NextBtn.disabled = true;
            
            // Limpiar preview si está en upload tab
            if (targetTab === 'upload') {
                uploadArea.style.display = 'block';
                uploadPreview.style.display = 'none';
                document.querySelectorAll('.existing-radiography-item').forEach(item => {
                    item.classList.remove('selected');
                });
            }
        });
    });
    
    // Manejo de subida de archivos
    radiographyFileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            manejarArchivoSeleccionado(this.files[0]);
        }
    });
    
    // Drag & Drop
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('dragover');
    });
    
    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
    });
    
    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            manejarArchivoSeleccionado(files[0]);
        }
    });
    
    // Remover archivo subido
    removeUploadBtn.addEventListener('click', function() {
        selectedRadiographyFile = null;
        uploadArea.style.display = 'block';
        uploadPreview.style.display = 'none';
        radiographyFileInput.value = '';
        analysisStep2NextBtn.disabled = true;
    });
    
    // Botón de análisis
    analysisStep2NextBtn.addEventListener('click', function() {
        if (!selectedRadiographyFile && !selectedRadiographyPath) return;
        
        activateAnalysisStep(3);
        realizarAnalisisIA();
    });
    
    // Botones de navegación del paso 2
    document.getElementById('analysisStep2PrevBtn').addEventListener('click', function() {
        activateAnalysisStep(1);
    });
    
    // Botones del paso 3
    document.getElementById('analysisStep3PrevBtn').addEventListener('click', function() {
        activateAnalysisStep(2);
    });
    
    document.getElementById('saveAnalysisBtn').addEventListener('click', guardarAnalisis);
    
    document.getElementById('downloadResultBtn').addEventListener('click', function() {
        const processedImage = document.getElementById('processedImage');
        const link = document.createElement('a');
        link.href = processedImage.src;
        link.download = `analisis_ia_${selectedPatientForAnalysis.cedula}_${Date.now()}.png`;
        link.click();
    });
    
    // Reintentar análisis
    document.getElementById('retryAnalysisBtn').addEventListener('click', function() {
        realizarAnalisisIA();
    });
    
    document.getElementById('backToSelectionBtn').addEventListener('click', function() {
        activateAnalysisStep(2);
    });
    
    // Imprimir diagnóstico
    const printDiagnosticBtnAnalysis = document.getElementById('printDiagnosticBtn');
    if (printDiagnosticBtnAnalysis) {
        printDiagnosticBtnAnalysis.addEventListener('click', function() {
            const diagnosticFullViewElement = document.getElementById('diagnosticFullView');
            if (!diagnosticFullViewElement) return;
            const printContent = diagnosticFullViewElement.innerHTML;
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
                <head>
                    <title>Análisis de Radiografía - PerioScan Pro</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        .diagnostic-full-container { max-width: 100%; }
                        .image-comparison { display: flex; gap: 20px; }
                        .image-section { flex: 1; }
                        .image-container img { max-width: 100%; height: auto; }
                        .step-actions { display: none; }
                    </style>
                </head>
                <body>${printContent}</body>
            </html>
        `);
        printWindow.document.close();
        printWindow.print();
    });
}
    
    // Inicialización
    if (document.querySelector('[data-panel="analyze-radiography"]')) {
        // Solo inicializar si el panel está presente
        document.querySelector('[data-panel="analyze-radiography"]').addEventListener('click', function() {
            selectedPatientForAnalysis = null;
            selectedRadiographyFile = null;
            selectedRadiographyPath = null;
            isNewUpload = false;
            activateAnalysisStep(1);
            buscarPacientesAnalisis();
        });
    }
});
</script>




<section class="content-panel" id="obtener_diagnostico">
    <div class="panel-header">
        <h3><i class="fas fa-file-medical-alt"></i> Visualizar Diagnósticos</h3>
        <div class="panel-actions">
            <button class="btn btn-secondary" data-panel="dashboard">
                <i class="fas fa-times"></i> Cancelar
            </button>
        </div>
    </div>
    
    <div class="panel-body">
        <div class="diagnosis-step active" id="diagnosticStep1">
            <div class="step-header">
                <span class="step-number">1</span>
                <h4>Seleccionar Paciente</h4>
            </div>
            <div class="step-content">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="diagnosticPatientSearch" placeholder="Buscar paciente...">
                </div>
                <div class="patient-list" id="diagnosticPatientList">
                    <div class="loading-state">
                        <i class="fas fa-spinner fa-spin"></i>
                        <span>Cargando pacientes...</span>
                    </div>
                </div>
                <div class="step-actions">
                    <button class="btn btn-next" id="diagnosticStep1NextBtn" disabled>
                        Siguiente <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <div class="diagnosis-step" id="diagnosticStep2">
            <div class="step-header">
                <span class="step-number">2</span>
                <h4>Seleccionar Diagnóstico</h4>
            </div>
            <div class="step-content">
                <div class="patient-preview-container" id="diagnosticPreviewContainer">
                    <div class="patient-preview" id="diagnosticPreview"></div>
                </div>
                <div class="diagnostic-list-container">
                    <div class="diagnostic-list" id="diagnosticList"></div>
                </div>
                <div class="step-actions">
                    <button class="btn btn-prev">
                        <i class="fas fa-arrow-left"></i> Anterior
                    </button>
                    <button class="btn btn-primary" id="viewDiagnosticBtn" disabled>
                        <i class="fas fa-eye"></i> Ver Diagnóstico Completo
                    </button>
                </div>
            </div>
        </div>
        
        <div class="diagnosis-step" id="diagnosticStep3">
    <div class="step-header">
        <span class="step-number">3</span>
        <h4>Ficha de Diagnóstico</h4>
    </div>
    <div class="step-content">
        <div class="diagnostic-full-view" id="diagnosticFullView">
            <style>
                /* Estilos para el contenedor principal del diagnóstico */
                .diagnostic-full-container {
                    width: 100%;
                    max-width: 1200px;
                    margin: 0 auto;
                    background: white;
                    border-radius: 10px;
                    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
                    overflow: hidden;
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    color: #333;
                }

                /* Estilos para el encabezado */
                .diagnostic-full-header {
                    background: linear-gradient(135deg, #007bff, #28a745);
                    color: white;
                    padding: 20px;
                    border-radius: 8px 8px 0 0;
                }

                .diagnostic-full-header h4 {
                    margin: 0;
                    color: white !important;
                    font-size: 22px;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                }

                .diagnostic-meta {
                    margin-top: 12px;
                    display: flex;
                    gap: 20px;
                    flex-wrap: wrap;
                }

                .meta-item {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    color: #f8f9fa;
                    font-weight: 500;
                }

                /* Información del paciente */
                .diagnostic-patient-info {
                    background: #f8f9fa;
                    padding: 20px;
                    border-bottom: 1px solid #dee2e6;
                    display: flex;
                    align-items: center;
                    gap: 15px;
                }

                .patient-avatar {
                    width: 60px;
                    height: 60px;
                    background: linear-gradient(135deg, #6c757d, #495057);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }

                .patient-avatar i {
                    font-size: 40px;
                    color: white;
                }

                .patient-details h5 {
                    margin: 0 0 5px 0;
                    color: #343a40;
                    font-size: 18px;
                }

                .patient-details p {
                    margin: 2px 0;
                    color: #6c757d;
                }

                /* Contenido principal del diagnóstico */
                .diagnostic-content-container {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 20px;
                    padding: 25px;
                    background: white;
                    min-height: 400px;
                }

                /* Sección de descripción del diagnóstico */
                .diagnostic-content-section h5 {
                    color: #343a40;
                    margin-bottom: 15px;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                }

                .diagnostic-text {
                    background: #f8f9fa;
                    padding: 20px;
                    border-radius: 8px;
                    border-left: 4px solid #007bff;
                    height: 300px;
                    overflow-y: auto;
                }

                .diagnostic-text p {
                    color: #343a40;
                    line-height: 1.6;
                    margin: 0;
                    white-space: pre-wrap;
                }

                /* Sección de radiografía */
                .radiography-section h5 {
                    color: #343a40;
                    margin-bottom: 15px;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                }

                .radiography-viewer {
                    background: #f8f9fa;
                    border-radius: 8px;
                    border: 2px solid #dee2e6;
                    overflow: hidden;
                    height: 300px;
                    position: relative;
                }

                .radiography-loader {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    height: 100%;
                    color: #6c757d;
                }

                #radiographyImage {
                    width: 100%;
                    height: 100%;
                    object-fit: contain;
                    display: none;
                    cursor: zoom-in;
                    transition: transform 0.3s ease;
                }

                .no-radiography-placeholder {
                    background: #f8f9fa;
                    border-radius: 8px;
                    border: 2px dashed #dee2e6;
                    height: 300px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #6c757d;
                    text-align: center;
                }

                /* Controles de radiografía */
                .radiography-controls {
                    margin-top: 15px;
                    display: flex;
                    gap: 10px;
                    justify-content: center;
                }

                /* Estilos responsivos */
                @media (max-width: 768px) {
                    .diagnostic-content-container {
                        grid-template-columns: 1fr !important;
                        gap: 15px !important;
                    }
                    
                    .radiography-viewer,
                    .diagnostic-text {
                        height: 250px !important;
                    }
                    
                    .radiography-controls {
                        flex-direction: column !important;
                        align-items: center !important;
                    }
                }
            </style>
            
            <div class="diagnostic-full-container">
                <div class="diagnostic-full-header">
                    <h4><i class="fas fa-file-medical-alt"></i> Diagnóstico Periodontal</h4>
                    <div class="diagnostic-meta">
                        <div class="meta-item">
                            <i class="fas fa-calendar-alt"></i>
                            <span id="diagnosticDate"></span>
                        </div>
                        <div class="meta-item" id="diagnosticRadiographyIdContainer" style="display: none;">
                            <i class="fas fa-x-ray"></i>
                            <span id="diagnosticRadiographyId"></span>
                        </div>
                    </div>
                </div>
                
                <div class="diagnostic-patient-info">
                    <div class="patient-avatar" id="diagnosticAvatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="patient-details">
                        <h5 id="patientName"></h5>
                        <p><strong>Cédula:</strong> <span id="patientCedula"></span></p>
                        <p><strong>Edad:</strong> <span id="patientEdad"></span> años</p>
                    </div>
                </div>
                
                <div class="diagnostic-content-container">
                    <div class="diagnostic-content-section">
                        <h5><i class="fas fa-file-medical-alt" style="color: #007bff;"></i> Descripción del Diagnóstico</h5>
                        <div class="diagnostic-text">
                            <p id="diagnosticTextContent"></p>
                            <textarea id="diagnosticTextarea" class="form-control" style="display: none; height: 300px;"></textarea>
                        </div>
                    </div>
                    
                    <div class="radiography-section" id="radiographySection">
                        </div>
                </div>
            </div>
        </div>
        <div class="step-actions">
            <button class="btn btn-prev">
                <i class="fas fa-arrow-left"></i> Volver a la lista
            </button>
            <button class="btn btn-warning" id="modifyDiagnosticBtn">
                <i class="fas fa-edit"></i> Modificar
            </button>
            <button class="btn btn-danger" id="deleteDiagnosticBtn">
                <i class="fas fa-trash-alt"></i> Eliminar
            </button>

        </div>
    </div>
</div>
    </div>
</section>





<script> 
// Reemplaza la sección del script de diagnósticos en tu archivo principal
// --- FUNCIÓN DE CONFIRMACIÓN PREMIUM ---
window.showConfirm = function(title, message, onConfirm) {
    let overlay = document.querySelector('.modal-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'modal-overlay';
        document.body.appendChild(overlay);
    }

    overlay.innerHTML = `
        <div class="confirm-modal">
            <div class="confirm-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="confirm-title">${title}</div>
            <div class="confirm-message">${message}</div>
            <div class="confirm-buttons">
                <button class="confirm-btn btn-no">Cancelar</button>
                <button class="confirm-btn btn-yes">Sí, Eliminar</button>
            </div>
        </div>
    `;

    const btnNo = overlay.querySelector('.btn-no');
    const btnYes = overlay.querySelector('.btn-yes');

    const close = () => {
        overlay.classList.remove('active');
        setTimeout(() => overlay.remove(), 400);
    };

    btnNo.onclick = close;
    btnYes.onclick = () => {
        close();
        onConfirm();
    };

    // Disparar animación
    setTimeout(() => overlay.classList.add('active'), 100);
}

// --- FUNCIÓN DE NOTIFICACIÓN PREMIUM (TOAST) ---
window.showToast = function(message, type = 'success') {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast-notification ${type}`;
    
    const icon = type === 'success' ? 'fa-check-double' : 'fa-circle-exclamation';
    const title = type === 'success' ? 'Operación Exitosa' : 'Ha ocurrido un error';
    
    toast.innerHTML = `
        <div class="toast-icon">
            <i class="fas ${icon}"></i>
        </div>
        <div class="toast-content">
            <div class="toast-title">${title}</div>
            <div class="toast-message">${message}</div>
        </div>
        <div class="toast-close">
            <i class="fas fa-times"></i>
        </div>
        <div class="toast-progress"></div>
    `;

    // Cerrar al clickear X
    toast.querySelector('.toast-close').onclick = () => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 600);
    };

    container.appendChild(toast);

    // Disparar animación de entrada
    setTimeout(() => toast.classList.add('show'), 100);

    // Auto eliminación después de 4 segundos
    setTimeout(() => {
        if (toast.parentElement) {
            toast.classList.remove('show');
            setTimeout(() => {
                if (toast.parentElement) toast.remove();
            }, 600);
        }
    }, 4000);
}

document.addEventListener('DOMContentLoaded', function () {

    // Elementos del DOM
    const diagnosticPatientSearch = document.getElementById('diagnosticPatientSearch');
    const diagnosticPatientList = document.getElementById('diagnosticPatientList');
    const diagnosticStep1NextBtn = document.getElementById('diagnosticStep1NextBtn');
    const diagnosticPreviewContainer = document.getElementById('diagnosticPreviewContainer');
    const diagnosticPreview = document.getElementById('diagnosticPreview');
    const diagnosticList = document.getElementById('diagnosticList');
    const viewDiagnosticBtn = document.getElementById('viewDiagnosticBtn');
    const diagnosticFullView = document.getElementById('diagnosticFullView');
    const deleteDiagnosticBtn = document.getElementById('deleteDiagnosticBtn');
    const printDiagnosticBtn = document.getElementById('printDiagnosticBtn');

    const modifyDiagnosticBtn = document.getElementById('modifyDiagnosticBtn');
// Nueva variable de estado para controlar el modo de edición
let isEditing = false;
    
    // Variables de estado
    let selectedPatient = null;
    let selectedDiagnostic = null;
    let diagnosticos = [];
    
    // Paso 1: Buscar y seleccionar paciente
async function buscarPacientesDiagnosticos(busqueda = '') {
    diagnosticPatientList.innerHTML = `
        <div class="loading-state">
            <i class="fas fa-spinner fa-spin"></i>
            <span>Cargando pacientes...</span>
        </div>
    `;
    
    try {
        const response = await fetch(`get_pacientes.php?search=${encodeURIComponent(busqueda)}`);
        const data = await response.json();
        
        if (!data.success) throw new Error(data.message || 'Error al obtener los datos');
        
        diagnosticPatientList.innerHTML = '';
        diagnosticStep1NextBtn.disabled = true;
        
        if (data.pacientes.length === 0) {
            diagnosticPatientList.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-user-slash"></i>
                    <p>No se encontraron pacientes</p>
                    ${busqueda ? `<small>Para: "${busqueda}"</small>` : ''}
                </div>
            `;
            return;
        }
        
        data.pacientes.forEach(paciente => {
            const patientItem = document.createElement('div');
            patientItem.className = 'patient-item';
            patientItem.style.cursor = 'pointer';
            
            // Determinar qué avatar mostrar (foto o ícono por defecto)
            let avatarHTML = '';
            if (paciente.foto_base64) {
                avatarHTML = `<img src="${paciente.foto_base64}" alt="${paciente.nombre} ${paciente.apellido}" class="patient-avatar-img">`;
            } else {
                avatarHTML = `<i class="fas fa-user"></i>`;
            }
            
            patientItem.innerHTML = `
                <div class="patient-avatar">
                    ${avatarHTML}
                </div>
                <div class="patient-info">
                    <h5>${paciente.nombre} ${paciente.apellido}</h5>
                    <p>Cédula: ${paciente.cedula} | Edad: ${paciente.edad}</p>
                </div>
            `;
            
            patientItem.addEventListener('click', function() {
                document.querySelectorAll('.patient-item').forEach(item => {
                    item.classList.remove('selected');
                });
                this.classList.add('selected');
                selectedPatient = paciente;
                diagnosticStep1NextBtn.disabled = false;
            });
            
            diagnosticPatientList.appendChild(patientItem);
        });
    } catch (error) {
        console.error("Error en buscarPacientesDiagnosticos:", error);
        diagnosticPatientList.innerHTML = `
            <div class="error-state">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Error al cargar pacientes</p>
                <small>${error.message}</small>
            </div>
        `;
    }
}
    // Navegación entre pasos
    function activateStep(stepNumber) {
        document.querySelectorAll('.diagnosis-step').forEach(step => {
            step.classList.remove('active');
        });
        document.getElementById(`diagnosticStep${stepNumber}`).classList.add('active');
    }

    // Función para habilitar o deshabilitar la edición
function habilitarEdicion(habilitar) {
    // Obtenemos referencias seguras a los elementos
    const diagnosticTextContent = document.getElementById('diagnosticTextContent');
    const diagnosticTextarea = document.getElementById('diagnosticTextarea');
    // Obtenemos los botones localmente si no están definidos globalmente o para asegurar la referencia
    const modifyBtn = document.getElementById('modifyDiagnosticBtn') || modifyDiagnosticBtn;
    const printBtn = document.getElementById('printDiagnosticBtn'); // Este puede ser null

    if (habilitar) {
        isEditing = true;
        // Oculta el párrafo y muestra el textarea
        if(diagnosticTextContent) diagnosticTextContent.style.display = 'none';
        if(diagnosticTextarea) {
            diagnosticTextarea.style.display = 'block';
            if(diagnosticTextContent) diagnosticTextarea.value = diagnosticTextContent.innerText.trim();
        }

        // Cambia el botón de "Modificar" a "Guardar"
        if(modifyBtn) {
            modifyBtn.innerHTML = '<i class="fas fa-save"></i> Guardar Cambios';
            modifyBtn.classList.remove('btn-warning');
            modifyBtn.classList.add('btn-success');
        }

        // Deshabilita el botón de imprimir (si existe) para evitar errores
        if(printBtn) printBtn.disabled = true;
        
    } else {
        isEditing = false;
        // Oculta el textarea y muestra el párrafo
        if(diagnosticTextContent) diagnosticTextContent.style.display = 'block';
        if(diagnosticTextarea) diagnosticTextarea.style.display = 'none';

        // Cambia el botón de "Guardar" a "Modificar"
        if(modifyBtn) {
            modifyBtn.innerHTML = '<i class="fas fa-edit"></i> Modificar';
            modifyBtn.classList.remove('btn-success');
            modifyBtn.classList.add('btn-warning');
        }

        // Habilita el botón de imprimir (si existe)
        if(printBtn) printBtn.disabled = false;
    }
}
    
    // Botón siguiente del paso 1
    diagnosticStep1NextBtn.addEventListener('click', async function() {
        if (!selectedPatient) return;

        // Determinar qué avatar mostrar
        let avatarHTML = '';
        if (selectedPatient.foto_base64) {
            avatarHTML = `<img src="${selectedPatient.foto_base64}" alt="${selectedPatient.nombre}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">`;
        } else {
            avatarHTML = `<i class="fas fa-user-circle"></i>`;
        }

        // Mostrar vista previa del paciente
        diagnosticPreview.innerHTML = `
            <div class="preview-content">
                <div class="preview-avatar">
                    ${avatarHTML}
                </div>
                <div class="preview-info">
                    <h4>${selectedPatient.nombre} ${selectedPatient.apellido}</h4>
                    <p>Cédula: ${selectedPatient.cedula}</p>
                    <p>Edad: ${selectedPatient.edad} años</p>
                </div>
            </div>
        `;
        diagnosticPreviewContainer.style.display = 'block';
        
        // Cargar diagnósticos del paciente
        await cargarDiagnosticosPaciente(selectedPatient.id);
        
        // Ir al paso 2
        activateStep(2);
    });

    // Escuchador de eventos para el botón de modificar/guardar (Movido afuera para evitar duplicados)
    modifyDiagnosticBtn.addEventListener('click', async function() {
        if (!selectedDiagnostic) {
            alert("Por favor, seleccione un diagnóstico primero.");
            return;
        }

        if (isEditing) {
            // Modo de guardado
            const id_diagnostico = selectedDiagnostic.id_diagnostico;
            const nuevo_contenido = document.getElementById('diagnosticTextarea').value;

            // Mostrar estado de carga
            modifyDiagnosticBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
            modifyDiagnosticBtn.disabled = true;

            try {
                const response = await fetch('modificar_diagnostico.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id_diagnostico: id_diagnostico,
                        contenido_diagnostico: nuevo_contenido
                    })
                });

                const data = await response.json();

                if (data.success) {
                    showToast("¡Diagnóstico modificado con éxito!", "success");
                    
                    // Actualiza el texto del diagnóstico en la vista
                    document.getElementById('diagnosticTextContent').innerText = nuevo_contenido;

                    // Actualiza el objeto `selectedDiagnostic` con el nuevo contenido
                    selectedDiagnostic.descripcion_diagnostico = nuevo_contenido;

                    // Regresa al modo de visualización
                    habilitarEdicion(false);

                } else {
                    showToast("Error al modificar el diagnóstico: " + data.message, "error");
                    habilitarEdicion(true); // Permanece en modo de edición si falla
                }

            } catch (error) {
                console.error('Error en la comunicación con el servidor:', error);
                showToast("Ocurrió un error en la comunicación con el servidor.", "error");
                habilitarEdicion(true); // Permanece en modo de edición si falla
            } finally {
                modifyDiagnosticBtn.disabled = false;
            }

        } else {
            // Modo de modificación (edición)
            habilitarEdicion(true);
        }
    });
    
    // Botón anterior del paso 2
    document.querySelector('#diagnosticStep2 .btn-prev').addEventListener('click', function() {
        activateStep(1);
    });
    
    // Botón anterior del paso 3
    document.querySelector('#diagnosticStep3 .btn-prev').addEventListener('click', function() {
        activateStep(2);
    });
    
    // Cargar diagnósticos del paciente seleccionado
    async function cargarDiagnosticosPaciente(pacienteId) {
        diagnosticList.innerHTML = `
            <div class="loading-state">
                <i class="fas fa-spinner fa-spin"></i>
                <span>Cargando diagnósticos...</span>
            </div>
        `;
        viewDiagnosticBtn.disabled = true;
        
        try {
            const response = await fetch(`get_diagnosticos.php?id_paciente=${pacienteId}`);
            const data = await response.json();
            
            if (!data.success) throw new Error(data.message || 'Error al obtener los diagnósticos');
            
            diagnosticList.innerHTML = '';
            diagnosticos = data.diagnosticos;
            selectedDiagnostic = null;
            
            if (diagnosticos.length === 0) {
                diagnosticList.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-file-medical"></i>
                        <p>No se encontraron diagnósticos para este paciente</p>
                    </div>
                `;
                return;
            }
            
            diagnosticos.forEach((diagnostico, index) => {
                const diagnosticItem = document.createElement('div');
                diagnosticItem.className = 'diagnostic-item';
                diagnosticItem.id = `diagnostic-row-${diagnostico.id_diagnostico}`;
                diagnosticItem.style.cursor = 'pointer';
                diagnosticItem.style.padding = '15px';
                diagnosticItem.style.margin = '10px 0';
                diagnosticItem.style.border = '1px solid #2c364d';
                diagnosticItem.style.borderRadius = '8px';
                diagnosticItem.style.backgroundColor = '#232b3e';
                diagnosticItem.style.transition = 'all 0.3s ease';
                
                // Seleccionar automáticamente el primer diagnóstico
                if (index === 0) {
                    diagnosticItem.classList.add('selected');
                    diagnosticItem.style.backgroundColor = '#007bff';
                    diagnosticItem.style.borderColor = '#007bff';
                    selectedDiagnostic = diagnostico;
                    viewDiagnosticBtn.disabled = false;
                }
                
                diagnosticItem.innerHTML = `
                    <div class="diagnostic-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <div class="diagnostic-date" style="display: flex; align-items: center; gap: 8px; color: #fff;">
                            <i class="fas fa-calendar-day"></i>
                            <strong>${diagnostico.fecha_corta}</strong>
                        </div>
                        ${diagnostico.id_radiografia ? `
                        <div class="diagnostic-radiography" style="display: flex; align-items: center; gap: 8px; color: #90caf9; font-size: 13px;">
                            <i class="fas fa-x-ray"></i>
                            Radiografía ID: ${diagnostico.id_radiografia}
                        </div>
                        ` : ''}
                        <button class="btn-delete" title="Eliminar este diagnóstico" 
                                onclick="event.stopPropagation(); window.eliminarDiagnostico(${diagnostico.id_diagnostico}, '${diagnostico.fecha_corta}')"
                                style="background: rgba(220, 53, 69, 0.2); color: #ff6b6b; border: 1px solid rgba(220, 53, 69, 0.4); padding: 5px 8px; border-radius: 4px; cursor: pointer; transition: all 0.3s; margin-left:10px;">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                    <div class="diagnostic-content">
                        <p style="color: #c9d1e6; margin: 0; line-height: 1.4; font-size: 14px;">
                            ${diagnostico.descripcion_diagnostico ? 
                                diagnostico.descripcion_diagnostico.substring(0, 150) + 
                                (diagnostico.descripcion_diagnostico.length > 150 ? '...' : '') : 
                                'No hay descripción disponible'}
                        </p>
                    </div>
                `;
                
                // Agregar efectos hover
                diagnosticItem.addEventListener('mouseenter', function() {
                    if (!this.classList.contains('selected')) {
                        this.style.backgroundColor = '#2c3e50';
                        this.style.transform = 'translateY(-2px)';
                        this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
                    }
                });
                
                diagnosticItem.addEventListener('mouseleave', function() {
                    if (!this.classList.contains('selected')) {
                        this.style.backgroundColor = '#232b3e';
                        this.style.transform = 'translateY(0)';
                        this.style.boxShadow = 'none';
                    }
                });
                
                diagnosticItem.addEventListener('click', function() {
                    document.querySelectorAll('.diagnostic-item').forEach(item => {
                        item.classList.remove('selected');
                        item.style.backgroundColor = '#232b3e';
                        item.style.borderColor = '#2c364d';
                    });
                    this.classList.add('selected');
                    this.style.backgroundColor = '#007bff';
                    this.style.borderColor = '#007bff';
                    this.style.transform = 'scale(1.02)';
                    selectedDiagnostic = diagnostico;
                    viewDiagnosticBtn.disabled = false;
                });
                
                diagnosticList.appendChild(diagnosticItem);
            });
        } catch (error) {
            console.error("Error al cargar diagnósticos:", error);
            diagnosticList.innerHTML = `
                <div class="error-state">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>Error al cargar diagnósticos</p>
                    <small>${error.message}</small>
                </div>
            `;
        }
    }
    
    // Ver diagnóstico completo
    // Ver diagnóstico completo
    viewDiagnosticBtn.addEventListener('click', function() {
        if (!selectedDiagnostic) {
            alert('Por favor, selecciona un diagnóstico primero.');
            return;
        }
        try {
            mostrarDiagnosticoCompleto(selectedDiagnostic);
            activateStep(3);
        } catch (error) {
            console.error('Error al mostrar diagnóstico:', error);
            alert('Error al visualizar los detalles: ' + error.message);
        }
    });
    
    // Función mejorada para mostrar diagnóstico completo
    function mostrarDiagnosticoCompleto(diagnostico) {
        // Obtenemos referencias a los elementos con verificación
        const els = {
            name: document.getElementById('patientName'),
            cedula: document.getElementById('patientCedula'),
            edad: document.getElementById('patientEdad'),
            date: document.getElementById('diagnosticDate'),
            radIdContainer: document.getElementById('diagnosticRadiographyIdContainer'),
            radId: document.getElementById('diagnosticRadiographyId'),
            content: document.getElementById('diagnosticTextContent'),
            textarea: document.getElementById('diagnosticTextarea'),
            radSection: document.getElementById('radiographySection'),
            avatar: document.getElementById('diagnosticAvatar')
        };

        // Verificar que exista paciente seleccionado
        if (!selectedPatient) {
            console.error("No hay paciente seleccionado");
            return;
        }

        // Asignar valores de forma segura
        if (els.name) els.name.textContent = `${selectedPatient.nombre} ${selectedPatient.apellido}`;
        if (els.cedula) els.cedula.textContent = selectedPatient.cedula || '';
        if (els.edad) els.edad.textContent = selectedPatient.edad || '';
        
        // Avatar
        if (els.avatar) {
            if (selectedPatient.foto_base64) {
                 els.avatar.innerHTML = `<img src="${selectedPatient.foto_base64}" alt="Foto" class="patient-avatar-img">`;
            } else {
                 els.avatar.innerHTML = `<i class="fas fa-user-circle"></i>`;
            }
        }

        // Fecha y diagnóstico
        if (els.date) els.date.textContent = `Fecha: ${diagnostico.fecha_formateada || diagnostico.fecha_corta}`;
        
        const descripcion = diagnostico.descripcion_diagnostico || 'Sin descripción disponible.';
        if (els.content) els.content.textContent = descripcion;
        if (els.textarea) els.textarea.value = descripcion;

        // Radiografía ID
        if (els.radIdContainer && els.radId) {
            if (diagnostico.id_radiografia) {
                els.radIdContainer.style.display = 'flex';
                els.radId.textContent = `Radiografía ID: ${diagnostico.id_radiografia}`;
            } else {
                els.radIdContainer.style.display = 'none';
            }
        }

        // Sección de Radiografía
        if (els.radSection) {
            if (diagnostico.id_radiografia) {
                els.radSection.innerHTML = `
                    <h5><i class="fas fa-x-ray" style="color: #28a745;"></i> Radiografía Asociada</h5>
                    <div class="radiography-viewer">
                        <div id="radiographyLoader" class="radiography-loader">
                            <div><i class="fas fa-spinner fa-spin"></i><p>Cargando...</p></div>
                        </div>
                        <img id="radiographyImage" style="display:none;" 
                             onload="this.style.display='block'; document.getElementById('radiographyLoader').style.display='none';"
                             onerror="this.parentElement.innerHTML='<div class=\'error-msg\'>Error al cargar imagen</div>';"
                             onclick="openRadiographyModal(this.src)">
                    </div>
                    <div class="radiography-controls">
                        <button class="btn btn-sm btn-secondary" onclick="if(document.getElementById('radiographyImage').src) openRadiographyModal(document.getElementById('radiographyImage').src)">
                            <i class="fas fa-search-plus"></i> Ampliar
                        </button>
                    </div>`;
                
                // Cargar la imagen
                cargarRadiografiaDelDiagnostico(diagnostico.id_radiografia);
            } else {
                els.radSection.innerHTML = `
                    <h5><i class="fas fa-x-ray" style="color: #6c757d;"></i> Radiografía</h5>
                    <div class="no-radiography-placeholder">
                        <i class="fas fa-image" style="font-size: 3em; opacity: 0.3;"></i>
                        <p>No hay radiografía asociada</p>
                    </div>`;
            }
        }

        // Resetear modo edición
        if (typeof habilitarEdicion === 'function') habilitarEdicion(false);
    }

// Función para cargar la radiografía del diagnóstico
async function cargarRadiografiaDelDiagnostico(idRadiografia) {
    try {
        const response = await fetch(`get_radiografia_by_id.php?id=${idRadiografia}`);
        const data = await response.json();
        
        if (data.success && data.radiografia) {
            const img = document.getElementById('radiographyImage');
            if (img) {
                img.src = data.radiografia.ruta_archivo;
                img.alt = `Radiografía ID: ${idRadiografia}`;
            }
        } else {
            document.getElementById('radiographyLoader').innerHTML = `
                <div style="text-align:center;color:#dc3545;">
                    <i class="fas fa-exclamation-triangle" style="font-size:24px;margin-bottom:10px;"></i>
                    <p>No se pudo cargar la radiografía</p>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error al cargar radiografía:', error);
        document.getElementById('radiographyLoader').innerHTML = `
            <div style="text-align:center;color:#dc3545;">
                <i class="fas fa-exclamation-triangle" style="font-size:24px;margin-bottom:10px;"></i>
                <p>Error de conexión</p>
            </div>
        `;
    }
}

// Modal para ver radiografía en tamaño completo
function openRadiographyModal(imageSrc) {
    if (!imageSrc) return;
    
    // Crear modal si no existe
    let modal = document.getElementById('radiographyModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'radiographyModal';
        modal.className = 'radiography-modal';
        modal.innerHTML = `
            <div class="radiography-modal-content">
                <div class="radiography-modal-header">
                    <h4><i class="fas fa-x-ray"></i> Radiografía - Vista Ampliada</h4>
                    <button class="radiography-modal-close" onclick="closeRadiographyModal()">&times;</button>
                </div>
                <div class="radiography-modal-body">
                    <img id="radiographyModalImage" src="" alt="Radiografía" />
                </div>
                <div class="radiography-modal-footer">
                    <button class="btn btn-secondary" onclick="closeRadiographyModal()">
                        <i class="fas fa-times"></i> Cerrar
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
        
        // Agregar estilos del modal
        if (!document.getElementById('radiographyModalStyles')) {
            const style = document.createElement('style');
            style.id = 'radiographyModalStyles';
            style.innerHTML = `
                .radiography-modal {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0, 0, 0, 0.9);
                    display: none;
                    align-items: center;
                    justify-content: center;
                    z-index: 3000;
                    backdrop-filter: blur(5px);
                }
                
                .radiography-modal.active {
                    display: flex;
                }
                
                .radiography-modal-content {
                    background: white;
                    border-radius: 12px;
                    max-width: 90vw;
                    max-height: 90vh;
                    display: flex;
                    flex-direction: column;
                    overflow: hidden;
                    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
                }
                
                .radiography-modal-header {
                    padding: 15px 20px;
                    background: #007bff;
                    color: white;
                    display: flex;
                    justify-content: between;
                    align-items: center;
                }
                
                .radiography-modal-header h4 {
                    margin: 0;
                    color: white !important;
                }
                
                .radiography-modal-close {
                    background: none;
                    border: none;
                    color: white;
                    font-size: 24px;
                    cursor: pointer;
                    margin-left: auto;
                }
                
                .radiography-modal-body {
                    padding: 0;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    min-height: 400px;
                    max-height: 70vh;
                    overflow: auto;
                }
                
                .radiography-modal-body img {
                    max-width: 100%;
                    max-height: 100%;
                    object-fit: contain;
                }
                
                .radiography-modal-footer {
                    padding: 15px 20px;
                    text-align: center;
                    border-top: 1px solid #dee2e6;
                }
            `;
            document.head.appendChild(style);
        }
    }
    
    // Mostrar la imagen en el modal
    document.getElementById('radiographyModalImage').src = imageSrc;
    modal.classList.add('active');
    
    // Cerrar modal con ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeRadiographyModal();
    });
}

// Función para cerrar el modal de radiografía
function closeRadiographyModal() {
    const modal = document.getElementById('radiographyModal');
    if (modal) {
        modal.classList.remove('active');
    }
}

// Función para descargar radiografía
async function downloadRadiography(idRadiografia) {
    try {
        const response = await fetch(`get_radiografia_by_id.php?id=${idRadiografia}`);
        const data = await response.json();
        
        if (data.success && data.radiografia) {
            const link = document.createElement('a');
            link.href = data.radiografia.ruta_archivo;
            link.download = `Radiografia_${idRadiografia}.jpg`;
            link.click();
        } else {
            alert('No se pudo descargar la radiografía');
        }
    } catch (error) {
        console.error('Error al descargar radiografía:', error);
        alert('Error al descargar la radiografía');
    }
}

// Estilos adicionales para mejorar la visualización en pantallas pequeñas
const additionalStyles = `
    @media (max-width: 768px) {
        .diagnostic-content-container {
            grid-template-columns: 1fr !important;
            gap: 15px !important;
        }
        
        .radiography-viewer,
        .diagnostic-text {
            height: 250px !important;
        }
        
        .radiography-controls {
            flex-direction: column !important;
            align-items: center !important;
        }
        
        .radiography-modal-content {
            max-width: 95vw !important;
            max-height: 95vh !important;
        }
    }
`;

// Agregar estilos adicionales
if (!document.getElementById('diagnosticRadiographyStyles')) {
    const style = document.createElement('style');
    style.id = 'diagnosticRadiographyStyles';
    style.innerHTML = additionalStyles;
    document.head.appendChild(style);
}
    
    // Función para ver radiografía (placeholder)
    window.verRadiografia = function(idRadiografia) {
        // Implementar según tu backend
        alert(`Mostrar radiografía ID: ${idRadiografia}`);
        // Ejemplo: window.open(`ver_radiografia.php?id=${idRadiografia}`, '_blank');
    };
    
    // Función para imprimir diagnóstico
    if (printDiagnosticBtn) {
        printDiagnosticBtn.addEventListener('click', function() {
            if (!selectedDiagnostic) return;
            window.print();
        });
    }
    
    // Configurar búsqueda en tiempo real
    if (diagnosticPatientSearch) {
        diagnosticPatientSearch.addEventListener('input', function() {
            buscarPacientesDiagnosticos(this.value);
        });
    }
    
    // Cargar pacientes al abrir el panel
    document.querySelectorAll('.menu-btn[data-panel="obtener_diagnostico"]').forEach(btn => {
        btn.addEventListener('click', function() {
            activateStep(1);
            selectedPatient = null;
            selectedDiagnostic = null;
            diagnosticos = [];
            if (diagnosticPatientList.children.length === 0 || 
                diagnosticPatientList.querySelector('.empty-state') || 
                diagnosticPatientList.querySelector('.error-state') ||
                diagnosticPatientList.querySelector('.loading-state')) {
                buscarPacientesDiagnosticos();
            }
        });
    });
    
    // --- FUNCIÓN PARA ELIMINAR DIAGNÓSTICO ---
    window.eliminarDiagnostico = function(id, fecha) {
        window.showConfirm(
            "¿Eliminar Diagnóstico?",
            `¿Estás seguro de que deseas eliminar el diagnóstico del <strong>${fecha}</strong>? Esta acción no se puede deshacer.`,
            async () => {
                try {
                    const response = await fetch('eliminar_diagnostico.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ id_diagnostico: id })
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        window.showToast("Diagnóstico eliminado correctamente", "success");
                        
                        // Animación de salida y remoción en tiempo real de la lista
                        const row = document.getElementById(`diagnostic-row-${id}`);
                        if (row) {
                            row.style.transform = "translateX(50px)";
                            row.style.opacity = "0";
                            setTimeout(() => {
                                row.remove();
                                // Si la lista queda vacía, mostrar mensaje
                                if (diagnosticList.children.length === 0) {
                                    diagnosticList.innerHTML = '<div class="empty-state"><i class="fas fa-file-medical"></i><p>No quedan diagnósticos para este paciente</p></div>';
                                    viewDiagnosticBtn.disabled = true;
                                }
                            }, 500);
                        }
                        
                        // Si el diagnóstico eliminado era el seleccionado, volver a la lista
                        if (selectedDiagnostic && selectedDiagnostic.id_diagnostico == id) {
                            selectedDiagnostic = null;
                            viewDiagnosticBtn.disabled = true;
                            if (document.getElementById('diagnosticStep3').classList.contains('active')) {
                                activateStep(2);
                            }
                        }
                    } else {
                        window.showToast("Error al eliminar: " + data.message, "error");
                    }
                } catch (error) {
                    console.error('Error:', error);
                    window.showToast("Error de conexión al servidor", "error");
                }
            }
        );
    };

    // Event listener para el botón de eliminar en la ficha completa (Step 3)
    if (deleteDiagnosticBtn) {
        deleteDiagnosticBtn.addEventListener('click', function() {
            if (selectedDiagnostic) {
                window.eliminarDiagnostico(selectedDiagnostic.id_diagnostico, selectedDiagnostic.fecha_corta);
            }
        });
    }

    // Inicializar
    buscarPacientesDiagnosticos();
});
</script>





<script>
document.addEventListener('DOMContentLoaded', function () {
    const patientInfoSearch = document.getElementById('patientInfoSearch');
    const patientInfoList = document.getElementById('patientInfoList');
    const patientPreviewContainer = document.getElementById('patientPreviewContainer');
    const patientPreview = document.getElementById('patientPreview');
    const patientFullViewContainer = document.getElementById('patientFullViewContainer');
    const patientFullView = document.getElementById('patientFullView');

    // Variables para almacenar las referencias de los manejadores de eventos
    let escKeyHandler = null;

    // Función para buscar pacientes (utiliza tu backend PHP)
    async function buscarPacientesInfo(busqueda = '') {
        patientInfoList.innerHTML = `
            <div class="loading-state">
                <i class="fas fa-spinner fa-spin"></i>
                <span>Cargando pacientes...</span>
            </div>
        `;
        
        try {
            const response = await fetch(`get_paciente_info.php?search=${encodeURIComponent(busqueda)}`);
            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }
            const data = await response.json();
            
            if (!data.success) {
                throw new Error(data.message || 'Error al obtener los datos de los pacientes');
            }
            
            patientInfoList.innerHTML = '';
            patientPreviewContainer.style.display = 'none';
            patientFullViewContainer.style.display = 'none';
            
            if (data.pacientes.length === 0) {
                patientInfoList.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-user-slash"></i>
                        <p>No se encontraron pacientes</p>
                        ${busqueda ? `<small>Para: "${busqueda}"</small>` : ''}
                    </div>
                `;
                return;
            }
            
            data.pacientes.forEach(paciente => {
                const patientItem = document.createElement('div');
                patientItem.className = 'patient-item';
                patientItem.style.cursor = 'pointer';
                
                // Determinar qué avatar mostrar (foto o ícono por defecto)
                let avatarHTML = '';
                if (paciente.foto_base64) {
                    avatarHTML = `<img src="${paciente.foto_base64}" alt="${paciente.nombre} ${paciente.apellido}" class="patient-avatar-img">`;
                } else {
                    avatarHTML = `<i class="fas fa-user"></i>`;
                }
                
                patientItem.innerHTML = `
                    <div class="patient-avatar">
                        ${avatarHTML}
                    </div>
                    <div class="patient-info">
                        <h5>${paciente.nombre} ${paciente.apellido}</h5>
                        <p>Cédula: ${paciente.cedula} | Edad: ${paciente.edad}</p>
                    </div>
                `;
                
                patientItem.addEventListener('click', function() {
                    document.querySelectorAll('.patient-item').forEach(item => {
                        item.classList.remove('selected');
                    });
                    this.classList.add('selected');
                    mostrarVistaPrevia(paciente);
                });
                
                patientInfoList.appendChild(patientItem);
            });
        } catch (error) {
            console.error("Error en buscarPacientesInfo:", error);
            patientInfoList.innerHTML = `
                <div class="error-state">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>Error al cargar pacientes</p>
                    <small>${error.message}</small>
                </div>
            `;
        }
    }

    // Función para mostrar vista previa del paciente
    function mostrarVistaPrevia(paciente) {
        // Determinar qué avatar mostrar (foto o ícono por defecto)
        let avatarHTML = '';
        if (paciente.foto_base64) {
            avatarHTML = `<img src="${paciente.foto_base64}" alt="${paciente.nombre} ${paciente.apellido}" class="preview-avatar-img">`;
        } else {
            avatarHTML = `<i class="fas fa-user-circle default-avatar"></i>`;
        }
        
        patientPreview.innerHTML = `
            <div class="preview-content">
                <div class="preview-avatar">
                    ${avatarHTML}
                </div>
                <div class="preview-info" style="display: flex; align-items: center; gap: 12px;">
                    <h4 style="margin: 0 8px 0 0;">${paciente.nombre} ${paciente.apellido}</h4>
                    <div class="preview-actions" style="margin: 0;">
                        <button class="view-full-btn" id="viewFullPatientBtn">
                            <i class="fas fa-id-card"></i> Ver Ficha Completa
                        </button>
                    </div>
                </div>
            </div>
            <div style="margin-left: 98px;">
                <p><strong>Cédula:</strong> ${paciente.cedula}</p>
                <p><strong>Edad:</strong> ${paciente.edad} años</p>
            </div>
        `;
        
        patientPreviewContainer.style.display = 'block';
        patientFullViewContainer.style.display = 'none';

        document.getElementById('viewFullPatientBtn').addEventListener('click', function() {
            mostrarFichaCompleta(paciente);
        });
    }

    // Función para mostrar ficha completa del paciente
    function mostrarFichaCompleta(paciente) {
        // Determinar qué avatar mostrar (foto o ícono por defecto)
        let avatarHTML = '';
        if (paciente.foto_base64) {
            avatarHTML = `<img src="${paciente.foto_base64}" alt="${paciente.nombre} ${paciente.apellido}" class="full-avatar-img">`;
        } else {
            avatarHTML = `<i class="fas fa-user-circle"></i>`;
        }
        
        patientFullView.innerHTML = `
            <div class="patient-header">
                <button class="close-btn" id="closeFullViewBtn" aria-label="Cerrar Ficha">
                    <i class="fas fa-times"></i>
                </button>
                <div class="patient-avatar-container">
                    <div class="patient-avatar">
                        ${avatarHTML}
                    </div>
                </div>
                <h2>${paciente.nombre} ${paciente.apellido}</h2>
            </div>
            
            <div class="patient-body">
                <div class="info-section">
                    <h4><i class="fas fa-address-card"></i> Datos Personales</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <strong>Cédula:</strong>
                            <span>${paciente.cedula}</span>
                        </div>
                        <div class="info-item">
                            <strong>Edad:</strong>
                            <span>${paciente.edad} años</span>
                        </div>
                        <div class="info-item">
                            <strong>Género:</strong>
                            <span>${paciente.genero === 'M' ? 'Masculino' : 'Femenino'}</span>
                        </div>
                        <div class="info-item">
                            <strong>Fecha de Registro:</strong>
                            <span>${paciente.fecha_registro || 'No disponible'}</span>
                        </div>
                    </div>
                </div>
                
                <div class="info-section">
                    <h4><i class="fas fa-phone-alt"></i> Contacto</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <strong>Teléfono:</strong>
                            <span>${paciente.telefono || 'No disponible'}</span>
                        </div>
                        <div class="info-item">
                            <strong>Correo:</strong>
                            <span>${paciente.correo || 'No disponible'}</span>
                        </div>
                    </div>
                </div>

                <div class="info-section">
                    <h4><i class="fas fa-notes-medical"></i> Antecedentes Médicos</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <strong>Diabetes:</strong>
                            <span>${paciente.diabetes_paciente === 'Sí' ? 'Sí' : 'No'}</span>
                        </div>
                        <div class="info-item">
                            <strong>Hábitos de Fumador:</strong>
                            <span>${paciente.fumador_paciente || 'No especificado'}</span>
                        </div>
                        <div class="info-item full-width-item">
                            <strong>Alergias:</strong>
                            <span>${paciente.alergias_paciente || 'Ninguna conocida'}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="patient-footer">

                <button class="btn btn-pdf" onclick="window.open('generar_pdf_paciente.php?id_paciente=${paciente.id}', '_blank')">
                    <i class="fas fa-file-pdf"></i> Descargar Documentos
                </button>

                <button class="btn btn-danger" id="deletePatientBtn" style="background-color: #ff4757; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(255, 71, 87, 0.3);">
                    <i class="fas fa-trash-alt"></i> Eliminar Paciente
                </button>
            </div>
        `;
        
        patientFullViewContainer.style.display = 'block';
        patientPreviewContainer.style.display = 'none';
        patientInfoList.style.display = 'none';
        patientInfoSearch.parentElement.style.display = 'none';

        // El botón de cerrar se crea dinámicamente, así que el listener se añade aquí.
        document.getElementById('closeFullViewBtn').addEventListener('click', cerrarFichaCompleta);
        
        // Listener para eliminar paciente con confirmación mejorada
        const delBtn = document.getElementById('deletePatientBtn');
        if (delBtn) {
            delBtn.onclick = function() {
                eliminarPaciente(paciente);
            };
        }
        
        // Remover listener de tecla ESC anterior si existe y añadir el nuevo
        if (escKeyHandler) {
            document.removeEventListener('keydown', escKeyHandler);
        }
        escKeyHandler = function(e) {
            if (e.key === 'Escape' && patientFullViewContainer.style.display === 'block') {
                cerrarFichaCompleta();
            }
        };
        document.addEventListener('keydown', escKeyHandler);
    }

    // Función para cerrar la ficha completa
    function cerrarFichaCompleta() {
        patientFullViewContainer.style.display = 'none';
        patientPreviewContainer.style.display = 'none';
        patientInfoList.style.display = 'block';
        patientInfoSearch.parentElement.style.display = 'flex';
        
        if (escKeyHandler) {
            document.removeEventListener('keydown', escKeyHandler);
            escKeyHandler = null;
        }
    }

    // --- FUNCIÓN PARA ELIMINAR PACIENTE CON ROBUSTEZ ---
    async function eliminarPaciente(paciente) {
        if (!paciente || !paciente.id) {
            showToast("Error: No se pudo identificar al paciente", "error");
            return;
        }

        showConfirm(
            "¿Confirmar Eliminación?",
            `¿Estás seguro que deseas eliminar a <b>${paciente.nombre} ${paciente.apellido}</b>?<br><br>Esta acción es irreversible y borrará todos sus diagnósticos, radiografías y documentos.`,
            async () => {
                const btn = document.getElementById('deletePatientBtn');
                const originalHTML = btn.innerHTML;
                
                // Estado de carga
                btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Procesando...';
                btn.disabled = true;
                btn.style.opacity = '0.7';

                try {
                    const response = await fetch('eliminar_paciente.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id_paciente: paciente.id })
                    });

                    const data = await response.json();

                    if (data.success) {
                        showToast(data.message, "success");
                        cerrarFichaCompleta();
                        buscarPacientesInfo();
                    } else {
                        showToast(data.message || "No se pudo eliminar el paciente", "error");
                        btn.innerHTML = originalHTML;
                        btn.disabled = false;
                        btn.style.opacity = '1';
                    }
                } catch (error) {
                    console.error("Error al eliminar paciente:", error);
                    showToast("Error de comunicación con el servidor", "error");
                    btn.innerHTML = originalHTML;
                    btn.disabled = false;
                    btn.style.opacity = '1';
                }
            }
        );
    }

    // Estilos para la nueva interfaz
    const style = document.createElement('style');
    style.innerHTML = `
/* --- Estilos Generales y de Vista Previa --- */
.preview-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.preview-info h4 {
    margin: 0 8px 0 0;
    color: #fff;
    font-weight: 600;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.preview-actions {
    margin: 0;
}

.patient-preview-container {
    background: #232b3e;
    border-radius: 10px;
    padding: 18px;
    margin-bottom: 22px;
    border: 1px solid #1a2131;
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
}

.preview-content {
    display: flex;
    align-items: center;
    gap: 18px;
    position: relative;
}

.preview-info {
    flex: 1;
    min-width: 0;
}

.preview-info p {
    margin: 3px 0;
    font-size: 15px;
    color: #c9d1e6;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.preview-actions {
    margin-left: auto;
    display: flex;
    align-items: center;
    min-width: 180px;
    min-height: 48px;
    z-index: 10;
    background: transparent;
    position: relative;
    overflow: visible !important;
}

.preview-actions .btn,
.preview-actions button {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #007bff;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 10px 20px;
    font-weight: 500;
    box-shadow: 0 2px 6px rgba(0,0,0,0.10);
    transition: background 0.2s, box-shadow 0.2s, transform 0.2s;
    font-size: 15px;
    cursor: pointer;
    outline: none;
    min-width: 160px;
    margin-left: 8px;
    z-index: 2;
    position: relative;
}

.preview-actions .btn:hover,
.preview-actions button:hover {
    background: #0056b3;
    color: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.18);
    transform: translateY(-2px) scale(1.04);
}

/* --- Contenedor de Ficha Completa Integrado --- */
.patient-full-view-container {
    display: none;
    background: #f8fafc;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    margin-bottom: 22px;
    border: 1px solid #e0e6ef;
    animation: fadeIn 0.4s ease forwards;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.patient-full-view {
    width: 100%;
    background: #f8fafc;
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.patient-full-view * {
    color: #333 !important;
}

.patient-header {
    background: linear-gradient(135deg, #0a5cbf, #4d8eff);
    color: white;
    padding: 20px 25px;
    position: relative;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    align-items: center;
    gap: 20px;
}

.patient-header h2 {
    color: #fff !important;
    margin: 0;
    font-size: 24px;
    font-weight: 600;
}

.close-btn {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    width: 38px;
    height: 38px;
    border-radius: 50%;
    color: #fff !important;
    font-size: 22px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.2s ease-in-out;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
}

.close-btn:hover {
    background: rgba(255, 255, 255, 0.9);
    color: #dc3545 !important;
    transform: scale(1.1) rotate(90deg);
}

/* --- Estilos de Avatares --- */
.patient-avatar,
.preview-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: linear-gradient(135deg, #e9ecef 0%, #ced4da 100%);
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    border: 3px solid #fff;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.patient-avatar:hover,
.preview-avatar:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.patient-item .patient-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    border-width: 2px;
}

.patient-item .patient-avatar i {
    font-size: 24px;
    color: #6c757d;
}

.preview-content .preview-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
}

.preview-content .default-avatar {
    font-size: 60px;
    color: #6c757d;
}

.patient-header .patient-avatar {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    position: relative;
}

.patient-header .patient-avatar i {
    font-size: 45px;
    color: #6c757d;
}

.patient-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

/* --- Cuerpo y Secciones de Información --- */
.patient-body {
    padding: 25px;
    overflow-y: auto;
    flex-grow: 1;
    background: #f8fafc;
}

.info-section {
    margin-bottom: 25px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    border: 1px solid #e9ecef;
    overflow: hidden;
}

.info-section h4 {
    color: #fff !important;
    background: #6c757d;
    margin: 0;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 17px;
    font-weight: 600;
}

.info-section h4 i {
    font-size: 1.1em;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    padding: 20px;
}
   
.info-item {
    background: #f8f9fa;
    padding: 12px 15px;
    border-radius: 6px;
    border-left: 4px solid #007bff;
    transition: box-shadow 0.2s;
}

.info-item:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.info-item strong {
    display: block;
    color: #495057;
    font-size: 13px;
    margin-bottom: 4px;
    font-weight: 500;
    text-transform: uppercase;
}
.info-item span {
    font-size: 15px;
    color: #212529;
    font-weight: 500;
}

/* --- Footer de la Ficha --- */
.patient-footer {
    padding: 15px 25px;
    border-top: 1px solid #dee2e6;
    text-align: right;
    background: #fff;
    flex-shrink: 0;
}

.patient-footer .btn {
    background-color: #007bff;
    border-color: #007bff;
    color: white;
    padding: 10px 20px;
    font-size: 14px;
    font-weight: 500;
    border-radius: 6px;
    transition: all 0.2s;
}

.patient-footer .btn:hover {
    background-color: #0056b3;
    border-color: #0056b3;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3);
}

/* --- Estilos de Scrollbar --- */
.patient-body::-webkit-scrollbar {
    width: 8px;
}
.patient-body::-webkit-scrollbar-track {
    background: #f1f1f1;
}
.patient-body::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}
.patient-body::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

.btn-pdf {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}

.btn-pdf:hover {
    background-color: #c82333;
    border-color: #bd2130;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
}

/* --- Estilos de la Lista de Pacientes (Izquierda) --- */
.patient-list-container {
    max-height: 70vh;
    overflow-y: auto;
    padding-right: 10px;
}

.patient-item {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    border-bottom: 1px solid #2c364d;
    transition: background-color 0.2s;
    border-radius: 8px;
    margin-bottom: 8px;
    background-color: #232b3e;
}

.patient-item:last-child {
    border-bottom: none;
}

.patient-item:hover {
    background-color: #2c3e50;
}

.patient-item.selected {
    background-color: #007bff;
    color: #fff;
    box-shadow: 0 0 15px rgba(0, 123, 255, 0.5);
}

.patient-item.selected h5,
.patient-item.selected p {
    color: #fff !important;
}

.patient-item .patient-info {
    margin-left: 15px;
    flex-grow: 1;
}

.patient-item .patient-info h5 {
    margin: 0 0 4px 0;
    font-size: 16px;
    font-weight: 600;
    color: #e9ecef;
}

.patient-item .patient-info p {
    margin: 0;
    font-size: 13px;
    color: #adb5bd;
}

/* --- Estados de Carga, Vacío y Error --- */
.loading-state, .empty-state, .error-state {
    text-align: center;
    padding: 40px 20px;
    color: #adb5bd;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
.loading-state i, .empty-state i, .error-state i {
    font-size: 48px;
    margin-bottom: 15px;
    color: #007bff;
}
.empty-state i { color: #6c757d; }
.error-state i { color: #dc3545; }
.loading-state span, .empty-state p, .error-state p {
    font-size: 18px;
    margin-bottom: 5px;
}
.empty-state small, .error-state small {
    font-size: 14px;
}

/* --- Media Queries para Responsividad --- */
@media (max-width: 768px) {
    .preview-actions .btn,
    .preview-actions button {
        padding: 8px 12px;
        font-size: 13px;
        min-width: auto;
    }
    
    .preview-actions {
        margin-left: 8px;
        flex-direction: column;
        gap: 5px;
    }
    
    .patient-full-view {
        max-width: 100%;
    }

    .patient-header {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .patient-header h2 {
        font-size: 20px;
    }

    .info-section h4 {
        font-size: 16px;
    }

    .info-grid {
        grid-template-columns: 1fr;
    }
}
    `;
    document.head.appendChild(style);

    if (patientInfoSearch) {
        patientInfoSearch.addEventListener('input', function() {
            buscarPacientesInfo(this.value);
        });
    }

    const infoBtn = document.querySelector('[data-panel="patient-info"]');
    if (infoBtn) {
        infoBtn.addEventListener('click', function() {
            if (patientInfoList.children.length === 0 || patientInfoList.querySelector('.empty-state') || patientInfoList.querySelector('.error-state')) {
                buscarPacientesInfo();
            }
        });
    }
    
    // Carga inicial de pacientes (opcional)
    // buscarPacientesInfo(); // Descomenta si quieres cargar todos al inicio
});
</script>

<section class="content-panel" id="patient-info">
    <div class="panel-header">
        <h3><i class="fas fa-id-badge"></i> Información de Pacientes</h3>
    </div>
    <div class="panel-body">
        <!-- Vista previa arriba de la búsqueda -->
        <div class="patient-preview-container" id="patientPreviewContainer" style="display: none;">
            <div class="patient-preview" id="patientPreview"></div>
        </div>
        
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="patientInfoSearch" placeholder="Buscar paciente...">
        </div>
        
        <div class="patient-list" id="patientInfoList"></div>
        
        <!-- Contenedor para la ficha completa (inicialmente oculto) -->
        <div class="patient-full-view-container" id="patientFullViewContainer" style="display: none;">
            <div class="patient-full-view" id="patientFullView"></div>
        </div>
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Elementos
    const abrirModalBtn = document.getElementById('abrirModalRadiografia');
    const modal = document.getElementById('radiografiaModal');
    const closeModalBtn = document.getElementById('closeRadiografiaModal');
    const gallery = document.getElementById('radiografiaModalGallery');
    const confirmBtn = document.getElementById('confirmRadiografiaBtn');
    const inputPaciente = document.getElementById('dpPacienteId');
    const inputRadiografia = document.getElementById('dpRadiografia');
    const seleccionadaDiv = document.getElementById('radiografiaSeleccionada');

    let radiografias = [];
    let seleccionada = null;  // Aquí estaba el error (se había colado un "as")

    // Abrir modal
    abrirModalBtn.addEventListener('click', async function() {
        if (!inputPaciente.value) {
            alert('Primero selecciona un paciente');
            return;
        }
        modal.classList.add('active');
        confirmBtn.disabled = true;
        seleccionada = null;
        seleccionadaDiv.innerHTML = '';
        gallery.innerHTML = '<div class="loading-state"><i class="fas fa-spinner fa-spin"></i> Cargando radiografías...</div>';
        
        // Cargar radiografías del paciente
        try {
            const res = await fetch('get_radiografias.php?id_paciente=' + inputPaciente.value);
            const data = await res.json();
            
            if (data.success && data.radiografias.length > 0) {
                radiografias = data.radiografias;
                gallery.innerHTML = '';
                
                data.radiografias.forEach(r => {
                    const item = document.createElement('div');
                    item.className = 'radiography-item';
                    item.style.cursor = 'pointer';

                    item.innerHTML = `
                        <div class="radiography-thumbnail">
                            <img src="${r.ruta_archivo}" alt="Radiografía ${r.id_radiografia}" />
                        </div>
                        <div class="radiography-info" style="color:#fff;">
                            <h5>ID: ${r.id_radiografia}</h5>
                            ${r.descripcion ? `<p>${r.descripcion}</p>` : ''}
                            <small>Fecha: ${r.fecha_subida}</small>
                        </div>
                    `;

                    item.addEventListener('click', function() {
                        // Remover selección previa
                        gallery.querySelectorAll('.radiography-item').forEach(i => {
                            i.style.border = 'none';
                            i.style.transform = 'none';
                        });
                        
                        // Resaltar elemento seleccionado
                        item.style.border = '2px solid #2196f3';
                        item.style.transform = 'scale(1.02)';
                        seleccionada = r;
                        confirmBtn.disabled = false;
                    });
                    
                    gallery.appendChild(item);
                });
            } else {
                gallery.innerHTML = '<div class="empty-state"><i class="fas fa-folder-open"></i> No hay radiografías</div>';
            }
        } catch (error) {
            console.error('Error al cargar radiografías:', error);
            gallery.innerHTML = '<div class="error-state"><i class="fas fa-exclamation-triangle"></i> Error al cargar radiografías</div>';
        }
    });

    // Cerrar modal
    closeModalBtn.addEventListener('click', function() {
        modal.classList.remove('active');
    });

    // Confirmar selección
    confirmBtn.addEventListener('click', function() {
        if (!seleccionada) return;
        
        inputRadiografia.value = seleccionada.id_radiografia;
        seleccionadaDiv.innerHTML = `
            <img src="${seleccionada.ruta_archivo}" alt="Radiografía seleccionada" 
                 style="width:60px;height:60px;object-fit:cover;border-radius:6px;border:1.5px solid #2196f3;">
            <div>
                <strong>ID: ${seleccionada.id_radiografia}</strong><br>
                <small style="color:#90caf9;">${seleccionada.fecha_subida}</small>
                ${seleccionada.descripcion ? `<p style="margin-top:5px;font-size:12px;">${seleccionada.descripcion}</p>` : ''}
            </div>
        `;
        modal.classList.remove('active');
    });

    // Cerrar modal con ESC o clic fuera
    window.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') modal.classList.remove('active');
    });
    
    modal.addEventListener('click', function(e) {
        if (e.target === modal) modal.classList.remove('active');
    });
});
</script>

<section class="content-panel" id="diagnostico_periodontal">
    <div class="panel-header">
        <h3><i class="fas fa-stethoscope"></i> Realizar Diagnóstico Periodontal</h3>
        <div class="panel-actions">
            <button class="btn btn-secondary" data-panel="dashboard">
                <i class="fas fa-times"></i> Cancelar
            </button>
        </div>
    </div>
  <form id="diagnosticoPeriodontalForm" method="post" onsubmit="return guardarDiagnostico(event)">
        <div class="form-section">
            <h4><i class="fas fa-user"></i> Selección de Paciente</h4>
 <!-- Reemplaza los campos del formulario de diagnóstico por este bloque para agregar iconos a cada campo -->
<div class="form-grid">
    <div class="form-group" style="position:relative;">
        <label for="dpPacienteSearch"><i class="fas fa-user"></i> Paciente</label>
        <i class="fas fa-user input-icon"></i>
        <input type="text" id="dpPacienteSearch" placeholder="Buscar paciente por nombre o cédula..." autocomplete="off" required>
        <input type="hidden" name="id_paciente" id="dpPacienteId" required>
        <div id="dpPacienteResults" class="autocomplete-results"></div>
    </div>
<!-- ...existing code... -->
<div class="form-group" style="position:relative;">
    <label for="dpRadiografia"><i class="fas fa-x-ray"></i> Radiografía</label>
    <input type="hidden" name="id_radiografia" id="dpRadiografia" required>
    <div id="radiografiaSeleccionada" style="display:flex;align-items:center;gap:12px;margin-top:6px;"></div>
    <button type="button" class="btn btn-secondary" id="abrirModalRadiografia" style="margin-top:8px;">
        <i class="fas fa-images"></i> Elegir radiografía
    </button>
</div>
<!-- ...existing code... -->
    <div class="form-group" style="position:relative;">
        <label for="fecha_diagnostico"><i class="fas fa-calendar-day"></i> Fecha</label>
        <i class="fas fa-calendar-day input-icon"></i>
        <input type="date" name="fecha_diagnostico" id="fecha_diagnostico" required>
    </div>
    <div class="form-group full-width" style="position:relative;">
        <label for="descripcion_diagnostico"><i class="fas fa-file-medical-alt"></i> Descripción</label>
        <i class="fas fa-file-medical-alt input-icon"></i>
        <textarea name="descripcion_diagnostico" id="descripcion_diagnostico" maxlength="2500" placeholder="Describe el diagnóstico..." style="min-height:120px;resize:vertical;"></textarea>
    </div>
            <button type="submit" class="btn btn-primary" style="margin-top:18px;">
                <i class="fas fa-save"></i> Guardar Diagnóstico
            </button>
        </div>
    </form>
</section>
<!-- Modal de selección de radiografía -->
<!-- Modal de selección de radiografía -->
<!-- Modal de selección de radiografía -->
<div id="radiografiaModal" class="image-modal">
  <div class="modal-content">
    <span class="close-button" id="closeRadiografiaModal">&times;</span>
    <h4><i class="fas fa-x-ray"></i> Selecciona una radiografía</h4>
    <div id="radiografiaModalGallery" class="radiography-gallery"></div>
    <div class="modal-actions">
      <button class="btn btn-primary" id="confirmRadiografiaBtn" disabled>Confirmar selección</button>
    </div>
  </div>
</div>



<script>

// Mejora el autocompletado para mostrar ícono y datos del paciente
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('dpPacienteSearch');
    const resultsDiv = document.getElementById('dpPacienteResults');
    const hiddenId = document.getElementById('dpPacienteId');
    const radiografiaSelect = document.getElementById('dpRadiografia');

    if (searchInput) {
        searchInput.addEventListener('input', async function () {
            const query = this.value.trim();
            hiddenId.value = '';
            radiografiaSelect.innerHTML = '<option value="">Seleccione una radiografía</option>';
            if (query.length < 2) {
                resultsDiv.innerHTML = '';
                return;
            }
            try {
                const res = await fetch('get_pacientes.php?search=' + encodeURIComponent(query));
                const data = await res.json();
                if (data.success && data.pacientes.length > 0) {
                    resultsDiv.classList.add('autocomplete-results');
                    resultsDiv.innerHTML = data.pacientes.map(p =>
                        `<div data-id="${p.id}" data-nombre="${p.nombre} ${p.apellido}">
                            <i class="fas fa-user"></i>
                            <span><strong>${p.nombre} ${p.apellido}</strong> <small style="color:#888;">(${p.cedula})</small></span>
                        </div>`
                    ).join('');
                } else {
                    resultsDiv.innerHTML = '<div><i class="fas fa-user-slash"></i> No se encontraron pacientes</div>';
                }
            } catch {
                resultsDiv.innerHTML = '<div><i class="fas fa-exclamation-triangle"></i> Error al buscar pacientes</div>';
            }
        });

        resultsDiv.addEventListener('click', function (e) {
            if (e.target && (e.target.dataset.id || e.target.closest('div[data-id]'))) {
                const target = e.target.dataset.id ? e.target : e.target.closest('div[data-id]');
                searchInput.value = target.dataset.nombre;
                hiddenId.value = target.dataset.id;
                resultsDiv.innerHTML = '';
                // Cargar radiografías del paciente seleccionado
                if (typeof cargarRadiografiasDiagnostico === 'function') {
                    cargarRadiografiasDiagnostico(hiddenId.value);
                }
            }
        });

        // Cerrar resultados al hacer clic fuera
        document.addEventListener('click', function (e) {
            if (!resultsDiv.contains(e.target) && e.target !== searchInput) {
                resultsDiv.innerHTML = '';
            }
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    // Mostrar el panel al hacer click en el menú
    document.querySelectorAll('.menu-btn[data-panel="diagnostico_periodontal"]').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.content-panel').forEach(panel => panel.classList.remove('active'));
            document.getElementById('diagnostico_periodontal').classList.add('active');
        });
    });

    // Llenar pacientes y radiografías dinámicamente
    async function cargarPacientesDiagnostico() {
        const select = document.getElementById('dpPaciente');
        if (!select) return;
        select.innerHTML = '<option value="">Seleccione un paciente</option>';
        try {
            const res = await fetch('get_pacientes.php');
            const data = await res.json();
            if (data.success && data.pacientes.length > 0) {
                data.pacientes.forEach(p => {
                    select.innerHTML += `<option value="${p.id}">${p.nombre} ${p.apellido} (${p.cedula})</option>`;
                });
            }
        } catch {}
    }
    async function cargarRadiografiasDiagnostico(pacienteId) {
        const select = document.getElementById('dpRadiografia');
        if (!select) return;
        select.innerHTML = '<option value="">Seleccione una radiografía</option>';
        if (!pacienteId) return;
        try {
            const res = await fetch('get_radiografias.php?id_paciente=' + pacienteId);
            const data = await res.json();
            if (data.success && data.radiografias.length > 0) {
                data.radiografias.forEach(r => {
                    select.innerHTML += `<option value="${r.id_radiografia}">ID ${r.id_radiografia} - ${r.fecha_subida}</option>`;
                });
            }
        } catch {}
    }
    // Al cambiar paciente, cargar radiografías
    document.getElementById('dpPaciente').addEventListener('change', function() {
        cargarRadiografiasDiagnostico(this.value);
    });

    // Cargar pacientes al abrir el panel
    document.querySelectorAll('.menu-btn[data-panel="diagnostico_periodontal"]').forEach(btn => {
        btn.addEventListener('click', cargarPacientesDiagnostico);
    });

    // Enviar formulario
    document.getElementById('diagnosticoPeriodontalForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        try {
            const res = await fetch('guardar_diagnostico.php', { method: 'POST', body: formData });
            const data = await res.json();
            if (data.success) {
                alert('Diagnóstico guardado correctamente');
                this.reset();
            } else {
                alert(data.message || 'Error al guardar diagnóstico');
            }
        } catch {
            alert('Error de comunicación con el servidor');
        }
    });
});
</script>

<script>
    async function guardarDiagnostico(event) {
    event.preventDefault();
    
    const form = event.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.innerHTML;
    
    // Mostrar estado de carga
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
    submitBtn.disabled = true;
    
    try {
        const formData = new FormData(form);
        
        const response = await fetch('guardar_diagnostico.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification(data.message, 'success');
            // Limpiar formulario si es necesario
            form.reset();
            document.getElementById('radiografiaSeleccionada').innerHTML = '';
        } else {
            showNotification(data.message || 'Error al guardar diagnóstico', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Error de conexión con el servidor', 'error');
    } finally {
        // Restaurar botón
        submitBtn.innerHTML = originalBtnText;
        submitBtn.disabled = false;
    }
}

// Función mejorada para mostrar notificaciones
// Función mejorada para mostrar notificaciones
function showNotification(message, type = 'info') {
    // Crear contenedor si no existe
    let container = document.getElementById('notificationContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'notificationContainer';
        container.className = 'notification-container';
        document.body.appendChild(container);
    }
    
    // Crear notificación
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    
    // Contenido de la notificación
    notification.innerHTML = `
        <div class="notification-content" style="flex: 1;">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
            <span>${message}</span>
        </div>
        <button class="close-btn" aria-label="Cerrar">&times;</button>
    `;
    
    // Evento para cerrar
    const closeBtn = notification.querySelector('.close-btn');
    closeBtn.addEventListener('click', () => {
        notification.classList.add('fade-out');
        setTimeout(() => notification.remove(), 300);
    });
    
    // Agregar al contenedor
    container.appendChild(notification);
    
    // Eliminar automáticamente después de 5 segundos
    setTimeout(() => {
        if (notification.parentNode) {
            notification.classList.add('fade-out');
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
    
    // Asegurar que el contenedor esté visible
    container.style.display = 'block';
}
</script>

<body>
    <div class="notification-container" id="notificationContainer"></div>
    <!-- Resto de tu HTML -->

<!-- El resto de tu código permanece exactamente igual -->
<!-- ...existing code... -->
<section class="content-panel active" id="dashboard">
    <div class="welcome-container">
        
        <div class="welcome-hero">
            <h1>Bienvenido a <span class="brand-highlight">PerioScan Pro</span></h1>
            <p class="hero-subtitle">El estándar de oro en diagnóstico periodontal asistido por Inteligencia Artificial.</p>
        </div>

        <!-- Panel de Estadísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon patients">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-value"><?php echo $count_pacientes; ?></span>
                    <span class="stat-label">Pacientes Registrados</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon radiographies">
                    <i class="fas fa-x-ray"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-value"><?php echo $count_radios; ?></span>
                    <span class="stat-label">Radiografías</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon diagnoses">
                    <i class="fas fa-notes-medical"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-value"><?php echo $count_diagnosticos; ?></span>
                    <span class="stat-label">Diagnósticos</span>
                </div>
            </div>
        </div>

        <div class="ai-feature-card">
            <div class="ai-icon-wrapper">
                <i class="fas fa-brain ai-brain-icon"></i>
                <div class="ai-pulse-ring"></div>
            </div>
            <div class="ai-content">
                <h2><i class="fas fa-robot"></i> Detección de Pérdida Ósea con IA</h2>
                <p>
                    Este sistema integra algoritmos avanzados de <strong>Visión Computarizada</strong> entrenados para analizar radiografías dentales. 
                    Nuestra IA escanea pixel a pixel para identificar indicios sutiles de reabsorción ósea que podrían pasar desapercibidos, 
                    ayudándote a realizar diagnósticos más precisos y tempranos.
                </p>
                <div class="ai-badges">
                    <span class="badge"><i class="fas fa-bolt"></i> Análisis Rápido</span>
                    <span class="badge"><i class="fas fa-bullseye"></i> Alta Precisión</span>
                    <span class="badge"><i class="fas fa-shield-alt"></i> Soporte Clínico</span>
                </div>
            </div>
        </div>

        <div class="info-grid">
            
            <div class="info-card">
                <div class="card-icon color-red">
                    <i class="fas fa-tooth"></i>
                </div>
                <h3>¿Qué es la Periodontitis?</h3>
                <p>Es una enfermedad inflamatoria crónica que afecta los tejidos que rodean y sostienen los dientes. Si no se trata, puede llevar a la pérdida dental.</p>
            </div>

            <div class="info-card">
                <div class="card-icon color-orange">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h3>La Amenaza Silenciosa</h3>
                <p>A menudo es indolora en sus etapas iniciales. La IA ayuda a detectar la <strong>pérdida de inserción</strong> antes de que sea visible clínicamente.</p>
            </div>

            <div class="info-card">
                <div class="card-icon color-blue">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <h3>Conexión Sistémica</h3>
                <p>La salud periodontal está ligada a la salud general. Detectar problemas a tiempo reduce riesgos cardiovasculares y complicaciones diabéticas.</p>
            </div>

        </div>
    </div>
</section>

<section class="content-panel" id="new-patient">
    <div class="panel-header">
        <h3><i class="fas fa-user-plus"></i> Nuevo Paciente</h3>
        <div class="panel-actions">
            <button class="btn btn-secondary" data-panel="dashboard">
                <i class="fas fa-times"></i> Cancelar
            </button>
        </div>
    </div>

    <form id="patientForm" method="post" enctype="multipart/form-data">
        <div class="form-section">
            <h4><i class="fas fa-id-card"></i> Información Básica</h4>

            <!-- Contenedores para mensajes de éxito y error -->
            <div id="formSuccessMessage" style="display: none; background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin: 10px 0;">
                <i class="fas fa-check-circle"></i> <span id="successMessageText"></span>
            </div>
            <div id="formGeneralError" style="display: none; background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin: 10px 0;">
                <i class="fas fa-exclamation-circle"></i> <span id="generalErrorText"></span>
            </div>

            <!-- Campos del formulario -->
            <div class="form-grid">
                <div class="form-group">
                    <label for="nombre_paciente">Nombre</label>
                    <input type="text" id="nombre_paciente" name="nombre_paciente" required>
                </div>
                <div class="form-group">
                    <label for="apellido_paciente">Apellido</label>
                    <input type="text" id="apellido_paciente" name="apellido_paciente" required>
                </div>
                <div class="form-group">
                    <label for="cedula_paciente">Cédula</label>
                    <input type="text" id="cedula_paciente" name="cedula_paciente" required>
                </div>
                <div class="form-group">
                    <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                    <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
                </div>
                <div class="form-group">
                    <label for="genero">Género</label>
                    <select id="genero" name="genero" required>
                        <option value="M">Masculino</option>
                        <option value="F">Femenino</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="telefono_paciente">Teléfono</label>
                    <input type="text" id="telefono_paciente" name="telefono_paciente" required>
                </div>
                <div class="form-group">
                    <label for="correo_paciente">Correo</label>
                    <input type="email" id="correo_paciente" name="correo_paciente">
                </div>
            </div>

            <!-- Sección de Fotografía -->
            <h4><i class="fas fa-camera"></i> Fotografía del Paciente</h4>
            <div class="form-grid">
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Fotografía (opcional)</label>
                    
                    <!-- Input file completamente oculto -->
                    <input type="file" id="fotografia_paciente" name="fotografia_paciente" accept="image/*" style="position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; visibility: hidden;">
                    
                    <!-- Botón personalizado para subir foto -->
                    <div class="photo-upload-container">
                        <button type="button" id="photo-upload-btn" class="photo-upload-button">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Seleccionar fotografía</span>
                        </button>
                        <small class="upload-hint">
                            Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 5MB
                        </small>
                    </div>
                    
                    <!-- Vista previa de la imagen -->
                    <div id="preview-container" class="preview-container">
                        <div class="preview-wrapper">
                            <img id="image-preview" src="" alt="Vista previa" class="image-preview">
                            <div class="preview-overlay">
                                <button type="button" id="remove-image" class="remove-image-btn">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                                <button type="button" id="change-image" class="change-image-btn">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </div>
                        <p class="image-name" id="image-name"></p>
                    </div>
                </div>
            </div>

            <h4><i class="fas fa-heartbeat"></i> Historial Médico</h4>
            <div class="form-grid">
            
                 <!-- Fila 1 -->
                <div class="form-group">
                    <label for="diabetes">Diabetes</label>
                    <select id="diabetes_paciente" name="diabetes_paciente">
                        <option value="No">No</option>
                        <option value="Sí">Sí</option>
                    </select>
                </div>
                 <div class="form-group">
                    <label for="fumador">Fumador</label>
                    <select id="fumador_paciente" name="fumador_paciente">
                        <option value="No fuma">No fuma</option>
                        <option value="Menos de 10">Menos de 10/día</option>
                        <option value="Más de 10">Más de 10/día</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="alergias">Alergias (opcional)</label>
                    <input type="text" id="alergias_paciente" name="alergias_paciente" placeholder="Ej: Penicilina, polen...">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" id="submitBtn">
                <span id="submitText">Registrar Paciente</span>
                <span id="submitLoader" style="display: none;">
                    <i class="fas fa-spinner fa-spin"></i> Registrando...
                </span>
            </button>
        </div>
    </form>

    <style>
        .photo-upload-container {
            margin-top: 8px;
        }

        .photo-upload-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        }

        .photo-upload-button:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .photo-upload-button:active {
            transform: translateY(0);
        }

        .photo-upload-button i {
            font-size: 16px;
        }

        .upload-hint {
            color: #666;
            font-size: 12px;
            display: block;
            margin-top: 8px;
            font-style: italic;
        }

        .preview-container {
            margin-top: 15px;
            display: none;
        }

        .preview-wrapper {
            position: relative;
            display: inline-block;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .preview-wrapper:hover {
            transform: scale(1.02);
        }

        .image-preview {
            width: 200px;
            height: 200px;
            object-fit: cover;
            display: block;
            border: 3px solid #e2e8f0;
        }

        .preview-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .preview-wrapper:hover .preview-overlay {
            opacity: 1;
        }

        .remove-image-btn,
        .change-image-btn {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .remove-image-btn {
            color: #e53e3e;
        }

        .remove-image-btn:hover {
            background: #e53e3e;
            color: white;
        }

        .change-image-btn {
            color: #3182ce;
        }

        .change-image-btn:hover {
            background: #3182ce;
            color: white;
        }

        .image-name {
            margin-top: 8px;
            font-size: 13px;
            color: #4a5568;
            font-weight: 500;
        }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('fotografia_paciente');
        const previewContainer = document.getElementById('preview-container');
        const imagePreview = document.getElementById('image-preview');
        const imageName = document.getElementById('image-name');
        const removeButton = document.getElementById('remove-image');
        const changeButton = document.getElementById('change-image');
        const uploadButton = document.getElementById('photo-upload-btn');
        const form = document.getElementById('patientForm');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const submitLoader = document.getElementById('submitLoader');

        // Función para mostrar mensajes
        function showMessage(type, message) {
            const successDiv = document.getElementById('formSuccessMessage');
            const errorDiv = document.getElementById('formGeneralError');
            
            if (type === 'success') {
                document.getElementById('successMessageText').innerHTML = message;
                successDiv.style.display = 'block';
                errorDiv.style.display = 'none';
            } else {
                document.getElementById('generalErrorText').innerHTML = message;
                errorDiv.style.display = 'block';
                successDiv.style.display = 'none';
            }
            
            // Scroll al mensaje
            document.querySelector('.form-section').scrollIntoView({ behavior: 'smooth' });
        }

        // Función para abrir selector de archivos
        function openFileSelector() {
            fileInput.click();
        }

        // Event listeners para abrir selector
        uploadButton.addEventListener('click', openFileSelector);
        changeButton.addEventListener('click', openFileSelector);

        // Procesar archivo seleccionado
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            
            if (file) {
                // Validar tipo de archivo
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    showMessage('error', 'Por favor selecciona un archivo de imagen válido (JPG, PNG, GIF)');
                    fileInput.value = '';
                    return;
                }

                // Validar tamaño (5MB máximo)
                if (file.size > 5 * 1024 * 1024) {
                    showMessage('error', 'El archivo es demasiado grande. El tamaño máximo es 5MB');
                    fileInput.value = '';
                    return;
                }

                // Mostrar vista previa
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imageName.textContent = file.name;
                    previewContainer.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });

        // Quitar imagen
        removeButton.addEventListener('click', function() {
            fileInput.value = '';
            previewContainer.style.display = 'none';
            imagePreview.src = '';
            imageName.textContent = '';
        });

        // Manejar envío del formulario
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Ocultar mensajes anteriores
            document.getElementById('formSuccessMessage').style.display = 'none';
            document.getElementById('formGeneralError').style.display = 'none';
            
            // Mostrar loader
            submitText.style.display = 'none';
            submitLoader.style.display = 'inline-flex';
            submitBtn.disabled = true;

            // Crear FormData
            const formData = new FormData(form);
            
            console.log('Enviando datos del formulario...');
            
            // Enviar datos
            fetch('guardar_paciente.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                console.log('Respuesta recibida:', response.status);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                return response.text().then(text => {
                    console.log('Texto de respuesta:', text);
                    
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error('Error al parsear JSON:', e);
                        throw new Error('Respuesta del servidor no es JSON válido: ' + text);
                    }
                });
            })
            .then(data => {
                console.log('Datos recibidos:', data);
                
                if (data.success) {
                    showMessage('success', data.message);
                    form.reset();
                    previewContainer.style.display = 'none';
                } else {
                    showMessage('error', data.message || 'Error desconocido');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('error', 'Error de comunicación con el servidor: ' + error.message);
            })
            .finally(() => {
                // Ocultar loader
                submitText.style.display = 'inline';
                submitLoader.style.display = 'none';
                submitBtn.disabled = false;
            });
        });
    });
    </script>
</section>






  <!-- Buscar radiografias y Eliminar radiografias -->
<section class="content-panel" id="search-radiography">
    <div class="panel-header">
        <h3><i class="fas fa-search"></i> Buscar Radiografías</h3>
        <div class="panel-actions"></div>
    </div>

    <div class="panel-body">
        <div class="diagnosis-steps">
            <div class="step active" id="searchStep1">
                <div class="step-header">
                    <span class="step-number">1</span>
                    <h4>Seleccionar Paciente</h4>
                </div>
                <div class="step-content">
                    <div class="patient-selector">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="radiographyPatientSearch" placeholder="Buscar paciente..." oninput="buscarPacientesRadiografias()">
                        </div>

                        <div class="patient-list" id="radiographyPatientList">
                            <div class="loading-state">
                                <i class="fas fa-spinner fa-spin"></i>
                                <span>Cargando lista de pacientes...</span>
                            </div>
                        </div>
                    </div>
                    <div class="step-actions">
                        <button class="btn btn-next" data-next="searchStep2" disabled id="searchStep1NextBtn">
                            Siguiente <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="step" id="searchStep2">
                <div class="step-header">
                    <span class="step-number">2</span>
                    <h4>Lista de Radiografías</h4>
                </div>
                <div class="step-content">
                    <div class="radiography-list" id="radiographyList">
                        <div class="loading-state">
                            <i class="fas fa-spinner fa-spin"></i>
                            <span>Cargando radiografías...</span>
                        </div>
                    </div>
                    <div class="step-actions">
                        <button class="btn btn-prev" data-prev="searchStep1">
                            <i class="fas fa-arrow-left"></i> Anterior
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>










<!-- Guardar radiografia -->
<section class="content-panel" id="diagnosis">
                    <div class="panel-header">
                        <h3><i class="fas fa-diagnosis"></i> Diagnóstico Periodontal por Imagen</h3>
                        <div class="panel-actions">
                            
                        </div>
                    </div>

                    <div class="panel-body">
                        <!-- Notificación de éxito -->
                        <div id="successNotification" class="alert alert-success" style="display: none; position: relative; margin-bottom: 20px; padding: 15px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px;">
                            <i class="fas fa-check-circle"></i>
                            Se guardó la radiografía correctamente
                            <button type="button" class="close" onclick="document.getElementById('successNotification').style.display='none'" style="position: absolute; right: 15px; top: 15px; background: none; border: none; font-size: 18px; cursor: pointer; color: #155724;">
                                &times;
                            </button>
                        </div>

                        <div class="diagnosis-steps">
                            <div class="step active" id="step1">
                                <div class="step-header">
                                    <span class="step-number">1</span>
                                    <h4>Seleccionar Paciente</h4>
                                </div>
                                <div class="step-content">
                                    <div class="patient-selector">
                                        <div class="search-box">
    <i class="fas fa-search"></i>
    <input type="text" id="patientSearch" placeholder="Buscar paciente..." oninput="buscarPacientes()">
</div>

<div class="patient-list" id="patientList">
    <div class="loading-state">
        <i class="fas fa-spinner fa-spin"></i>
        <span>Cargando lista de pacientes...</span>
    </div>
</div>
                                    </div>
                                    <div class="step-actions">
                                        <button class="btn btn-next" data-next="step2" disabled id="step1NextBtn">
                                            Siguiente <i class="fas fa-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="step" id="step2">
                                <div class="step-header">
                                    <span class="step-number">2</span>
                                    <h4>Cargar Imágenes Periodontales</h4>
                                </div>
                                <div class="step-content">
                                    <div class="step-content">
                                        
<form id="uploadForm" action="guardar_radiografia.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_paciente" id="hiddenPatientId">
    <div class="step-content">
        <div class="upload-section">
            <div class="upload-area" id="uploadArea">
                <div class="upload-icon">
                    <i class="fas fa-cloud-upload-alt"></i>
                </div>
                <h5>Subir Radiografía para Análisis</h5>
                <p>Arrastra y suelta una imagen o haz clic para seleccionar</p>
                <input type="file" id="imageUpload" name="file[]" accept="image/*" multiple style="display: none;">
                <button type="button" class="btn btn-primary" onclick="document.getElementById('imageUpload').click()">
                    <i class="fas fa-folder-open"></i> Seleccionar Archivo
                </button>
            </div>
            <div class="upload-preview" id="uploadPreview" style="display: none;">
                <div class="preview-image">
                    <img id="previewImg" alt="Vista previa">
                </div>
                <div class="preview-info">
                    <p><strong>Archivo:</strong> <span id="fileName"></span></p>
                    <p><strong>Tamaño:</strong> <span id="fileSize"></span></p>
                </div>
                <button class="btn btn-danger btn-sm" id="removeUploadBtn">
                    <i class="fas fa-trash"></i> Quitar
                </button>
            </div>
        </div>
        
        <div id="errorMessage" style="color: red; display: none;">Por favor, selecciona un archivo antes de continuar.</div>
        
        <div class="step-actions">
            <button type="button" class="btn btn-prev" data-prev="step1">
                <i class="fas fa-arrow-left"></i> Anterior
            </button>
            <button type="submit" class="btn btn-next" id="step2NextBtn" disabled>
                <i class="fas fa-save"></i> Guardar Radiografía
            </button>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const uploadForm = document.getElementById('uploadForm');
        const imageUploadInput = document.getElementById('imageUpload');
        const errorMessage = document.getElementById('errorMessage');
        const successNotification = document.getElementById('successNotification');

        uploadForm.addEventListener('submit', function (event) {
            event.preventDefault();
            if (!imageUploadInput.files || imageUploadInput.files.length === 0) {
                errorMessage.style.display = 'block';
            } else {
                errorMessage.style.display = 'none';
                // Mostrar notificación de éxito
                successNotification.style.display = 'block';
                // Auto cerrar después de 5 segundos
                setTimeout(function() {
                    successNotification.style.display = 'none';
                }, 5000);
            }
        });

        const selectImagesBtn = document.getElementById('selectImagesBtn');
        if (selectImagesBtn) {
            selectImagesBtn.addEventListener('click', function () {
                imageUploadInput.click();
            });
        }
    });
</script>
                                        
                                        <div id="imagePreviewArea" class="preview-grid"></div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>

                <section class="content-panel" id="history">
                    <div class="panel-header">
                        <h3><i class="fas fa-history"></i> Historial Clínico</h3>
                    </div>
                    <div class="panel-body">
                         <p>Contenido del historial clínico. Deberás implementar la lógica PHP para cargar los datos aquí.</p>
                    </div>
                </section>

                <section class="content-panel" id="statistics">
                    <div class="panel-header">
                        <h3><i class="fas fa-chart-pie"></i> Estadísticas</h3>
                    </div>
                    <div class="panel-body">
                         <p>Contenido de estadísticas. Deberás implementar la lógica PHP para cargar los datos aquí.</p>
                    </div>
                </section>




<!--
=============================================================
  PASO 2 — AGREGA este bloque de <style> dentro de tu <style>
  existente (justo antes del </style> que ya tienes).
=============================================================
-->
<style>
/* =========================================================
   CALENDARIO — ESTILOS COMPLETOS
========================================================= */

/* --- Mascota Diente --- */
.cal-mascot-wrapper {
    display: flex;
    justify-content: center;
    margin: 18px 0 6px;
}
.cal-mascot {
    position: relative;
    animation: mascotFloat 3s ease-in-out infinite;
}
@keyframes mascotFloat {
    0%, 100% { transform: translateY(0px); }
    50%      { transform: translateY(-7px); }
}
/* parpadeo de pupilas */
.pupil-left, .pupil-right {
    animation: blink 4s ease-in-out infinite;
}
.pupil-right { animation-delay: 0.15s; }
@keyframes blink {
    0%,94%,100% { transform: scaleY(1); }
    96%         { transform: scaleY(0.15); }
}
/* movimiento de los ojos: mirar a la izquierda-derecha */
.pupil-left {
    animation: blinkLeft 4s ease-in-out infinite, lookAround 6s ease-in-out infinite;
}
.pupil-right {
    animation: blinkRight 4s ease-in-out infinite, lookAround 6s ease-in-out infinite;
    animation-delay: 0s, 0s;
}
@keyframes blinkLeft {
    0%,94%,100% { cy: 50; }
    96%         { cy: 50; transform: scaleY(0.15); }
}
@keyframes blinkRight {
    0%,94%,100% { cy: 50; }
    96%         { cy: 50; transform: scaleY(0.15); }
}
@keyframes lookAround {
    0%,100% { transform: translateX(0); }
    25%     { transform: translateX(-2.5px); }
    75%     { transform: translateX(2.5px); }
}
/* sonrisa pulsante */
.mascot-mouth {
    animation: smilePulse 2.5s ease-in-out infinite;
    transform-origin: 60px 76px;
}
@keyframes smilePulse {
    0%,100% { transform: scale(1); }
    50%     { transform: scale(1.08); }
}
/* burbuja de diálogo */
.mascot-bubble {
    position: absolute;
    top: -18px;
    right: -90px;
    background: linear-gradient(135deg, #fff9f0, #fff3e0);
    border: 2px solid #ffcc80;
    border-radius: 18px 18px 18px 4px;
    padding: 8px 14px;
    box-shadow: 0 3px 12px rgba(255,180,80,0.25);
    white-space: nowrap;
    animation: bubblePop 0.5s cubic-bezier(0.34,1.56,0.64,1) both;
}
.mascot-bubble::before {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 18px;
    width: 0; height: 0;
    border-left: 10px solid transparent;
    border-right: 10px solid transparent;
    border-top: 10px solid #ffcc80;
}
.mascot-bubble::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 20px;
    width: 0; height: 0;
    border-left: 8px solid transparent;
    border-right: 8px solid transparent;
    border-top: 8px solid #fff3e0;
}
@keyframes bubblePop {
    0%   { transform: scale(0); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}
.bubble-text {
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 600;
    color: #e67e22;
}

/* --- Navegación mes --- */
.cal-nav {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 18px;
    margin: 20px 0 14px;
}
.cal-nav-btn {
    background: linear-gradient(135deg, #1a2233, #2a3a50);
    border: 1px solid #3c4962;
    color: #7eb8da;
    width: 38px; height: 38px;
    border-radius: 50%;
    font-size: 16px;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.25s;
}
.cal-nav-btn:hover {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: #fff;
    border-color: transparent;
    box-shadow: 0 3px 12px rgba(0,123,255,0.4);
    transform: scale(1.1);
}
.cal-month-title {
    font-family: 'Poppins', sans-serif;
    font-size: 20px;
    font-weight: 600;
    color: #e8edf2;
    text-transform: capitalize;
    min-width: 180px;
    text-align: center;
}

/* --- Días de la semana --- */
.cal-weekdays {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 4px;
    max-width: 560px;
    margin: 0 auto 6px;
}
.cal-weekdays span {
    text-align: center;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 600;
    color: #7eb8da;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 6px 0;
}

/* --- Cuadrícula de días --- */
.cal-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 5px;
    max-width: 560px;
    margin: 0 auto 24px;
}
.cal-day {
    position: relative;
    aspect-ratio: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: rgba(255,255,255,0.04);
    border: 1px solid transparent;
    cursor: pointer;
    transition: all 0.2s;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 500;
    color: #c8d4df;
}
.cal-day:hover {
    background: rgba(0,123,255,0.12);
    border-color: rgba(0,123,255,0.35);
    color: #fff;
}
.cal-day.empty {
    cursor: default;
    background: transparent;
}
.cal-day.empty:hover {
    background: transparent;
    border-color: transparent;
}
.cal-day.today {
    background: linear-gradient(135deg, rgba(0,123,255,0.22), rgba(0,86,179,0.18));
    border-color: #007bff;
    color: #fff;
    font-weight: 700;
    box-shadow: 0 0 10px rgba(0,123,255,0.25);
}
.cal-day.selected {
    background: linear-gradient(135deg, #007bff, #0056b3);
    border-color: #007bff;
    color: #fff;
    font-weight: 700;
    box-shadow: 0 4px 14px rgba(0,123,255,0.45);
    transform: scale(1.08);
}
.cal-day.other-month {
    color: #4a5568;
}
.cal-day.other-month:hover {
    color: #8a9bb0;
}
/* punto de cita */
.cal-day .cal-dot {
    position: absolute;
    bottom: 5px;
    left: 50%;
    transform: translateX(-50%);
    width: 5px; height: 5px;
    border-radius: 50%;
    background: #2ed573;
    box-shadow: 0 0 5px rgba(46,213,115,0.5);
}

/* --- Sección citas del día --- */
.cal-appointments-section {
    max-width: 560px;
    margin: 0 auto;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px;
    padding: 18px 20px 16px;
}
.cal-appointments-title {
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    font-weight: 600;
    color: #7eb8da;
    margin-bottom: 12px;
}
.cal-appointments-title i {
    margin-right: 8px;
    color: #007bff;
}
.cal-no-appointments {
    color: #6b7a8d;
    font-size: 13px;
    font-style: italic;
    padding: 8px 0;
}
/* tarjeta de cita individual */
.cal-appt-card {
    display: flex;
    align-items: center;
    gap: 14px;
    background: rgba(0,123,255,0.08);
    border: 1px solid rgba(0,123,255,0.2);
    border-radius: 10px;
    padding: 10px 14px;
    margin-bottom: 8px;
    transition: all 0.2s;
}
.cal-appt-card:hover {
    background: rgba(0,123,255,0.14);
    border-color: rgba(0,123,255,0.4);
}
.cal-appt-time {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: #fff;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 700;
    border-radius: 8px;
    padding: 5px 10px;
    white-space: nowrap;
}
.cal-appt-info { flex-grow: 1; }
.cal-appt-info .appt-name {
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 600;
    color: #e8edf2;
}
.cal-appt-info .appt-type {
    font-size: 12px;
    color: #7eb8da;
}
.cal-appt-delete {
    background: none;
    border: none;
    color: #ff4757;
    font-size: 15px;
    cursor: pointer;
    padding: 4px 6px;
    border-radius: 6px;
    transition: background 0.2s;
}
.cal-appt-delete:hover {
    background: rgba(255,71,87,0.15);
}

/* --- Botón Nueva Cita --- */
.cal-add-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    margin-top: 16px;
    padding: 11px;
    background: linear-gradient(135deg, #2ed573, #17a64a);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.25s;
    box-shadow: 0 3px 12px rgba(46,213,115,0.3);
}
.cal-add-btn:hover {
    background: linear-gradient(135deg, #26c65a, #129140);
    transform: translateY(-2px);
    box-shadow: 0 5px 18px rgba(46,213,115,0.45);
}

/* --- Modal Nueva Cita --- */
.cal-modal-overlay {
    position: fixed; inset: 0;
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(6px);
    display: flex; align-items: center; justify-content: center;
    z-index: 20000;
    opacity: 0; visibility: hidden;
    transition: all 0.35s;
}
.cal-modal-overlay.open {
    opacity: 1; visibility: visible;
}
.cal-modal {
    background: linear-gradient(160deg, #1e2d3d, #1a2535);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px;
    padding: 32px 28px 28px;
    width: 90%; max-width: 420px;
    box-shadow: 0 24px 60px rgba(0,0,0,0.45);
    transform: scale(0.88) translateY(20px);
    transition: transform 0.38s cubic-bezier(0.34,1.56,0.64,1), opacity 0.35s;
    opacity: 0;
}
.cal-modal-overlay.open .cal-modal {
    transform: scale(1) translateY(0);
    opacity: 1;
}
.cal-modal-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 22px;
}
.cal-modal-header h4 {
    font-family: 'Poppins', sans-serif;
    font-size: 18px; font-weight: 700;
    color: #e8edf2;
}
.cal-modal-header h4 i { color: #007bff; margin-right: 10px; }
.cal-modal-close {
    background: none; border: none;
    color: #7eb8da; font-size: 20px;
    cursor: pointer; padding: 4px 8px; border-radius: 8px;
    transition: all 0.2s;
}
.cal-modal-close:hover { background: rgba(255,255,255,0.08); color: #fff; }

.cal-modal label {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 13px; font-weight: 600;
    color: #7eb8da;
    margin-bottom: 6px; margin-top: 16px;
}
.cal-modal label:first-of-type { margin-top: 0; }
.cal-modal input, .cal-modal select {
    width: 100%;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 10px;
    padding: 10px 14px;
    color: #e8edf2;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    outline: none;
    transition: border-color 0.25s, box-shadow 0.25s;
}
.cal-modal input:focus, .cal-modal select:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0,123,255,0.2);
}
.cal-modal select option { background: #1e2d3d; color: #e8edf2; }
.cal-modal input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(0.7);
    cursor: pointer;
}

.cal-modal-actions {
    display: flex; gap: 12px; margin-top: 24px;
}
.cal-modal-actions button {
    flex: 1;
    padding: 11px;
    border: none;
    border-radius: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px; font-weight: 600;
    cursor: pointer;
    transition: all 0.25s;
}
.cal-modal-cancel {
    background: rgba(255,255,255,0.07);
    color: #aab8c4;
}
.cal-modal-cancel:hover { background: rgba(255,255,255,0.12); color: #fff; }
.cal-modal-save {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: #fff;
    box-shadow: 0 3px 12px rgba(0,123,255,0.35);
}
.cal-modal-save:hover {
    background: linear-gradient(135deg, #1a8cff, #007bff);
    box-shadow: 0 5px 18px rgba(0,123,255,0.5);
    transform: translateY(-1px);
}
</style>

<!--
=============================================================
  PASO 3 — AGREGA este bloque de <script> justo ANTES del
  </body> de tu index.php (o justo después de los scripts
  que ya tienes al final).
=============================================================
-->
<script>
(function(){
    // =====================================================
    // STATE — datos del calendario (en memoria)
    // En producción, reemplazo las "appointments" por una
    // llamada AJAX a tu backend.
    // =====================================================
    let currentYear  = new Date().getFullYear();
    let currentMonth = new Date().getMonth();          // 0-11
    let selectedDate = null;                            // Date seleccionada

    // Ejemplo de citas simuladas (reemplaza por AJAX):
    // Formato clave: "YYYY-MM-DD"
    let appointments = {
        // rellenar con las fechas de hoy y mañana para que se vea el efecto
    };
    // Agregar una cita de ejemplo para HOY automáticamente
    (function(){
        const h = new Date();
        const k = h.getFullYear()+'-'+String(h.getMonth()+1).padStart(2,'0')+'-'+String(h.getDate()).padStart(2,'0');
        if(!appointments[k]) appointments[k] = [];
        appointments[k].push({ id: Date.now(), name:'María López', time:'09:00', type:'Revisión general' });
    })();

    // =====================================================
    // DOM refs
    // =====================================================
    const calGrid            = document.getElementById('calGrid');
    const calMonthTitle      = document.getElementById('calMonthTitle');
    const calPrevBtn         = document.getElementById('calPrevBtn');
    const calNextBtn         = document.getElementById('calNextBtn');
    const calAppointmentsList= document.getElementById('calAppointmentsList');
    const calAppointmentsTitle=document.getElementById('calAppointmentsTitle');
    const calAddBtn          = document.getElementById('calAddBtn');
    const mascotTextEl       = document.getElementById('mascotText');

    // =====================================================
    // MASCOTA — frases aleatorias
    // =====================================================
    const mascotPhrases = [
        '¡Agenda tu cita hoy! 😄',
        '¡Cuida tus dientes! 🦷',
        '¡Estoy aquí para ayudarte! 👋',
        '¡No olvides tu cita! 📅',
        '¡Sonrisa brillante! ✨',
        '¡Salud bucal = vida sana! 💪'
    ];
    let phraseIdx = 0;
    setInterval(function(){
        phraseIdx = (phraseIdx + 1) % mascotPhrases.length;
        mascotTextEl.style.opacity = '0';
        setTimeout(function(){
            mascotTextEl.textContent = mascotPhrases[phraseIdx];
            mascotTextEl.style.opacity = '1';
        }, 300);
    }, 4000);
    mascotTextEl.style.transition = 'opacity 0.3s';

    // =====================================================
    // UTILIDADES
    // =====================================================
    const meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio',
                   'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];

    function dateKey(y,m,d){
        return y+'-'+String(m+1).padStart(2,'0')+'-'+String(d).padStart(2,'0');
    }
    function daysInMonth(y,m){ return new Date(y, m+1, 0).getDate(); }
    function firstDayOfMonth(y,m){
        // JS: 0=Sun … 6=Sat  →  convertir a Lun=0 … Dom=6
        let d = new Date(y, m, 1).getDay();
        return (d === 0) ? 6 : d - 1;
    }

    // =====================================================
    // RENDERIZAR CALENDARIO
    // =====================================================
    function renderCalendar(){
        calGrid.innerHTML = '';
        calMonthTitle.textContent = meses[currentMonth] + ' ' + currentYear;

        const totalDays   = daysInMonth(currentYear, currentMonth);
        const startOffset = firstDayOfMonth(currentYear, currentMonth);
        const today       = new Date();

        // días del mes anterior (grises)
        const prevMonthDays = daysInMonth(currentYear, currentMonth - 1);
        for(let i = startOffset - 1; i >= 0; i--){
            const div = document.createElement('div');
            div.className = 'cal-day empty other-month';
            div.textContent = prevMonthDays - i;
            calGrid.appendChild(div);
        }

        // días del mes actual
        for(let d = 1; d <= totalDays; d++){
            const div = document.createElement('div');
            div.className = 'cal-day';
            div.textContent = d;

            const isToday = (d === today.getDate() && currentMonth === today.getMonth() && currentYear === today.getFullYear());
            if(isToday) div.classList.add('today');

            const selD = selectedDate;
            if(selD && selD.getDate()===d && selD.getMonth()===currentMonth && selD.getFullYear()===currentYear){
                div.classList.add('selected');
            }

            // punto verde si tiene citas
            const key = dateKey(currentYear, currentMonth, d);
            if(appointments[key] && appointments[key].length > 0){
                const dot = document.createElement('div');
                dot.className = 'cal-dot';
                div.appendChild(dot);
            }

            div.addEventListener('click', function(){
                selectedDate = new Date(currentYear, currentMonth, d);
                renderCalendar();
                renderAppointments();
            });

            calGrid.appendChild(div);
        }

        // días del mes siguiente (grises)
        const totalCells = startOffset + totalDays;
        const remaining  = (7 - (totalCells % 7)) % 7;
        for(let i = 1; i <= remaining; i++){
            const div = document.createElement('div');
            div.className = 'cal-day empty other-month';
            div.textContent = i;
            calGrid.appendChild(div);
        }
    }

    // =====================================================
    // RENDERIZAR CITAS DEL DÍA SELECCIONADO
    // =====================================================
    function renderAppointments(){
        if(!selectedDate){
            calAppointmentsList.innerHTML = '<p class="cal-no-appointments">Selecciona un día.</p>';
            calAppointmentsTitle.innerHTML = '<i class="fas fa-list-alt"></i> Citas del día';
            return;
        }
        const key   = dateKey(selectedDate.getFullYear(), selectedDate.getMonth(), selectedDate.getDate());
        const list  = appointments[key] || [];
        const label = selectedDate.getDate() + ' de ' + meses[selectedDate.getMonth()];
        calAppointmentsTitle.innerHTML = '<i class="fas fa-list-alt"></i> Citas — ' + label;

        if(list.length === 0){
            calAppointmentsList.innerHTML = '<p class="cal-no-appointments">No hay citas este día.</p>';
            return;
        }

        // ordenar por hora
        list.sort(function(a,b){ return a.time.localeCompare(b.time); });

        let html = '';
        list.forEach(function(appt){
            html += `
                <div class="cal-appt-card">
                    <span class="cal-appt-time">${appt.time}</span>
                    <div class="cal-appt-info">
                        <div class="appt-name">${appt.name}</div>
                        <div class="appt-type">${appt.type}</div>
                    </div>
                    <button class="cal-appt-delete" data-id="${appt.id}" title="Eliminar cita">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>`;
        });
        calAppointmentsList.innerHTML = html;

        // eventos eliminar
        calAppointmentsList.querySelectorAll('.cal-appt-delete').forEach(function(btn){
            btn.addEventListener('click', function(){
                const id = Number(this.dataset.id);
                appointments[key] = appointments[key].filter(function(a){ return a.id !== id; });
                if(appointments[key].length === 0) delete appointments[key];
                renderCalendar();
                renderAppointments();
            });
        });
    }

    // =====================================================
    // NAVEGACIÓN MES
    // =====================================================
    calPrevBtn.addEventListener('click', function(){
        currentMonth--;
        if(currentMonth < 0){ currentMonth = 11; currentYear--; }
        renderCalendar();
    });
    calNextBtn.addEventListener('click', function(){
        currentMonth++;
        if(currentMonth > 11){ currentMonth = 0; currentYear++; }
        renderCalendar();
    });

    // =====================================================
    // MODAL — NUEVA CITA
    // =====================================================
    // Crear modal dinámicamente
    const modalOverlay = document.createElement('div');
    modalOverlay.className = 'cal-modal-overlay';
    modalOverlay.id = 'calModalOverlay';
    modalOverlay.innerHTML = `
        <div class="cal-modal">
            <div class="cal-modal-header">
                <h4><i class="fas fa-calendar-plus"></i> Nueva Cita</h4>
                <button class="cal-modal-close" id="calModalClose"><i class="fas fa-times"></i></button>
            </div>
            <label>Nombre del Paciente</label>
            <input type="text" id="calInputName" placeholder="Ej: Juan Pérez">
            <label>Fecha</label>
            <input type="date" id="calInputDate">
            <label>Hora</label>
            <input type="time" id="calInputTime" value="09:00">
            <label>Tipo de Cita</label>
            <select id="calInputType">
                <option value="Revisión general">Revisión general</option>
                <option value="Limpieza dental">Limpieza dental</option>
                <option value="Tratamiento periodontal">Tratamiento periodontal</option>
                <option value="Diagnóstico">Diagnóstico</option>
                <option value="Seguimiento">Seguimiento</option>
                <option value="Urgencia">Urgencia</option>
            </select>
            <div class="cal-modal-actions">
                <button class="cal-modal-cancel" id="calModalCancel">Cancelar</button>
                <button class="cal-modal-save"   id="calModalSave">Guardar Cita</button>
            </div>
        </div>`;
    document.body.appendChild(modalOverlay);

    // refs modal
    const calInputName  = document.getElementById('calInputName');
    const calInputDate  = document.getElementById('calInputDate');
    const calInputTime  = document.getElementById('calInputTime');
    const calInputType  = document.getElementById('calInputType');
    const calModalClose = document.getElementById('calModalClose');
    const calModalCancel= document.getElementById('calModalCancel');
    const calModalSave  = document.getElementById('calModalSave');

    function openModal(){
        // pre-rellenar fecha seleccionada
        if(selectedDate){
            calInputDate.value = dateKey(selectedDate.getFullYear(), selectedDate.getMonth(), selectedDate.getDate());
        } else {
            const h = new Date();
            calInputDate.value = dateKey(h.getFullYear(), h.getMonth(), h.getDate());
        }
        calInputName.value = '';
        calInputTime.value = '09:00';
        modalOverlay.classList.add('open');
        setTimeout(function(){ calInputName.focus(); }, 250);
    }
    function closeModal(){ modalOverlay.classList.remove('open'); }

    calAddBtn.addEventListener('click', openModal);
    calModalClose.addEventListener('click', closeModal);
    calModalCancel.addEventListener('click', closeModal);
    modalOverlay.addEventListener('click', function(e){
        if(e.target === modalOverlay) closeModal();
    });

    calModalSave.addEventListener('click', function(){
        const name = calInputName.value.trim();
        const date = calInputDate.value;
        const time = calInputTime.value;
        const type = calInputType.value;

        if(!name){ calInputName.style.borderColor='#ff4757'; calInputName.focus(); return; }
        if(!date){ calInputDate.style.borderColor='#ff4757'; calInputDate.focus(); return; }
        // reset borde
        calInputName.style.borderColor = '';
        calInputDate.style.borderColor = '';

        if(!appointments[date]) appointments[date] = [];
        appointments[date].push({ id: Date.now(), name: name, time: time, type: type });

        // si la fecha guardada es el día seleccionado, actualizar vista
        if(selectedDate){
            const selKey = dateKey(selectedDate.getFullYear(), selectedDate.getMonth(), selectedDate.getDate());
            if(selKey === date) renderAppointments();
        }
        renderCalendar();
        closeModal();
    });

    // =====================================================
    // INIT — cuando el panel "calendar" se activa
    // =====================================================
    // Observar cuando el panel se hace visible (por MutationObserver)
    const calPanel = document.getElementById('calendar');
    if(calPanel){
        const observer = new MutationObserver(function(mutations){
            mutations.forEach(function(m){
                m.classList && m.classList.contains && null; // no-op guard
                if(calPanel.classList.contains('active')){
                    renderCalendar();
                    renderAppointments();
                }
            });
        });
        observer.observe(calPanel, { attributes: true, attributeFilter: ['class'] });
    }
    // También renderizar al cargar (por si el panel ya está activo)
    renderCalendar();
    renderAppointments();
})();
</script>
                 <section class="content-panel" id="settings">
                    <div class="panel-header">
                        <h3><i class="fas fa-cog"></i> Ajustes</h3>
                    </div>
                     <div class="panel-body">
                         <p>Contenido de ajustes.</p>
                    </div>
                </section>

                <section class="content-panel" id="users">
                    <div class="panel-header">
                        <h3><i class="fas fa-users-cog"></i> Usuarios</h3>
                    </div>
                     <div class="panel-body">
                         <p>Contenido de gestión de usuarios.</p>
                    </div>
                </section>

                <section class="content-panel" id="help">
                    <div class="panel-header">
                        <h3><i class="fas fa-question-circle"></i> Ayuda</h3>
                    </div>
                     <div class="panel-body">
                         <p>Contenido de ayuda y documentación.</p>
                    </div>
                </section>

            </div>
        </main>

        <aside class="model-panel">
            <div class="panel-header">
                <h3><i class="fas fa-robot"></i> PerioBot AI</h3>
                <div class="connection-status online" id="connectionStatus">
                    <span class="status-dot"></span>
                    <span class="status-text">Asistente Activo</span> 
                </div>
            </div>

            <div class="panel-body">
                
                <!-- Estadísticas Globales Impactantes -->
                <div class="dental-stats-section">
                    <h4 class="section-title"><i class="fas fa-globe-americas"></i> Impacto Global</h4>
                    
                    <div class="stat-row">
                        <div class="stat-label">Prevalencia Global</div>
                        <div class="stat-bar-container">
                            <div class="stat-bar" style="width: 50%" title="50% de adultos"></div>
                        </div>
                        <div class="stat-value">50%</div>
                    </div>
                    <div class="stat-subtext">Aprox. 3.5 mil millones de personas afectadas.</div>

                    <div class="stat-row">
                        <div class="stat-label">Casos Severos</div>
                        <div class="stat-bar-container">
                            <div class="stat-bar severe" style="width: 14%" title="14% de adultos"></div>
                        </div>
                        <div class="stat-value">14%</div>
                    </div>
                </div>

                <!-- Importancia del Diagnóstico Rápido -->
                <div class="rapid-diagnosis-card">
                    <div class="rd-header">
                        <i class="fas fa-stopwatch"></i>
                        <h5>Diagnóstico Precoz</h5>
                    </div>
                    <p class="rd-intro">¿Por qué usar IA para detectar periodontitis ahora?</p>
                    <ul class="rd-list">
                        <li><i class="fas fa-check-circle"></i> <strong>Detener Pérdida Ósea:</strong> Una vez perdida, la cresta alveolar no se regenera horizontalmente por sí sola.</li>
                        <li><i class="fas fa-check-circle"></i> <strong>Salud Sistémica:</strong> Reduce riesgo de diabetes tipo 2 y enfermedades cardiovasculares.</li>
                        <li><i class="fas fa-check-circle"></i> <strong>Menor Costo:</strong> Tratamientos preventivos son 10x más económicos que cirugías o implantes.</li>
                    </ul>
                </div>

                <!-- Información Adicional -->
                <div class="dental-info-flash">
                    <h4><i class="fas fa-info-circle"></i> Factor Crítico</h4>
                    
                    <div class="info-flash-item critical">
                        <span class="flash-label">Tabaquismo</span>
                        <span class="flash-value">Riesgo 3x mayor</span>
                    </div>

                    <div class="prevention-tip">
                        <i class="fas fa-heartbeat"></i>
                        <span>La terapia periodontal exitosa mejora el control glucémico en pacientes diabéticos.</span>
                    </div>
                </div>

                <!-- Chatbot Container -->
                <div class="chatbot-container" id="chatbotContainer">
                    <div class="chatbot-header">
                        <h4><i class="fas fa-comments"></i> Consultar Asistente</h4>
                        <div class="header-actions">
                            <span class="online-indicator"></span>
                            <button class="chatbot-minimize-btn" id="chatbotMinimizeBtn"><i class="fas fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="chatbot-body" id="chatbotBody">
                        <div class="chatbot-messages" id="chatbotMessages">
                            <div class="message bot">
                                <div class="message-content">
                                    <strong>IA:</strong> Hola doc. ¿Quieres analizar algún caso o revisar criterios de diagnóstico?
                                </div>
                            </div>
                        </div>
                        <div class="chatbot-input">
                            <input type="text" id="chatbotInput" placeholder="Pregunta sobre perio..." />
                            <button id="chatbotSendBtn"><i class="fas fa-paper-plane"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <!-- Estilos Dental "Cheveres" -->
    <style>
    /* Panel lateral elegante */
    .model-panel {
        background: linear-gradient(180deg, #1A2332 0%, #0F172A 100%);
        border-left: 1px solid rgba(255,255,255,0.08);
        color: #f1f5f9;
        display: flex; 
        flex-direction: column;
        height: 100vh; /* Ocupa todo el alto */
        position: sticky;
        top: 0;
        overflow-y: auto; /* Permite scroll si el contenido es largo */
        scrollbar-width: thin; /* Barra de scroll fina */
        scrollbar-color: #38bdf8 rgba(0,0,0,0.1);
    }
    
    /* Personalización para navegadores Webkit (Chrome, Safari, Edge) */
    .model-panel::-webkit-scrollbar {
        width: 6px;
    }
    .model-panel::-webkit-scrollbar-track {
        background: rgba(0,0,0,0.1);
    }
    .model-panel::-webkit-scrollbar-thumb {
        background: #38bdf8;
        border-radius: 10px;
    }

    .panel-body {
        padding: 20px;
        padding-bottom: 80px; /* Espacio extra para asegurar que se vea todo al final */
        flex: 1;
    }
    
    .connection-status.online .status-dot { background-color: #34d399; box-shadow: 0 0 8px rgba(52, 211, 153, 0.4); }
    .connection-status.online .status-text { color: #34d399; font-weight: 600; }

    /* Títulos Generales */
    .section-title {
        color: #38bdf8;
        margin-top: 0;
        margin-bottom: 15px;
        font-size: 0.95rem;
        display: flex; align-items: center; gap: 8px;
        text-transform: uppercase; letter-spacing: 0.5px;
    }

    /* Estadísticas Modernas */
    .dental-stats-section {
        background: rgba(255, 255, 255, 0.03);
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 20px;
    }
    .stat-row {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 5px;
    }
    .stat-label { font-size: 0.8rem; color: #94a3b8; width: 40%; }
    .stat-bar-container {
        flex-grow: 1; height: 6px; background: rgba(0,0,0,0.3);
        border-radius: 3px; overflow: hidden; margin: 0 10px;
    }
    .stat-bar { height: 100%; background: #38bdf8; border-radius: 3px; }
    .stat-bar.severe { background: #f87171; }
    .stat-value { width: 12%; text-align: right; font-weight: bold; font-size: 0.85rem; color: #fff; }
    .stat-subtext { font-size: 0.7rem; color: #64748b; margin-bottom: 12px; font-style: italic; }

    /* Diagnóstico Rápido Card */
    .rapid-diagnosis-card {
        background: linear-gradient(135deg, rgba(56, 189, 248, 0.1) 0%, rgba(15, 23, 42, 0.2) 100%);
        border: 1px solid rgba(56, 189, 248, 0.2);
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 20px;
    }
    .rd-header {
        display: flex; align-items: center; gap: 10px; margin-bottom: 10px;
    }
    .rd-header i { color: #38bdf8; font-size: 1.2rem; }
    .rd-header h5 { margin: 0; color: #e0f2fe; font-size: 1rem; }
    
    .rd-intro { font-size: 0.8rem; color: #bae6fd; margin-bottom: 10px; font-weight: 600; }
    
    .rd-list { list-style: none; padding: 0; margin: 0; }
    .rd-list li {
        font-size: 0.8rem; color: #cbd5e1;
        margin-bottom: 8px; display: flex; align-items: flex-start; gap: 8px;
    }
    .rd-list li i { color: #34d399; margin-top: 3px; font-size: 0.9rem; }
    .rd-list li strong { color: #fff; }

    /* Info Flash */
    .dental-info-flash { margin-top: 25px; }
    .dental-info-flash h4 { color: #f472b6; font-size: 0.9rem; margin-bottom: 15px; }
    
    .info-flash-item {
        display: flex; justify-content: space-between; align-items: center;
        background: rgba(15, 23, 42, 0.6);
        padding: 10px 12px;
        border-radius: 8px;
        margin-bottom: 8px;
        border-left: 3px solid #64748b;
    }
    .info-flash-item.critical { border-left-color: #f87171; }
    
    .flash-label { font-size: 0.8rem; color: #94a3b8; }
    .flash-value { font-size: 0.9rem; font-weight: bold; color: #fff; }

    .prevention-tip {
        margin-top: 15px;
        background: rgba(244, 114, 182, 0.1);
        border: 1px dashed rgba(244, 114, 182, 0.4);
        padding: 12px;
        border-radius: 8px;
        display: flex; gap: 10px; align-items: center;
    }
    .prevention-tip i { color: #f472b6; font-size: 1.2rem; }
    .prevention-tip span { font-size: 0.8rem; color: #fbcfe8; font-style: italic; }

    /* Estilos del Chatbot / Botón Inferior */
    .chatbot-container {
        margin-top: 25px;
        background: #111827; /* Fondo muy oscuro */
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid rgba(59, 130, 246, 0.3);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .chatbot-header {
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(90deg, #2563eb, #3b82f6);
        color: #fff;
        cursor: pointer;
    }
    .chatbot-header h4 { margin: 0; font-size: 0.95rem; font-weight: 700; display: flex; align-items: center; gap: 8px; }
    
    .header-actions { display: flex; align-items: center; gap: 10px; }
    .online-indicator {
        width: 8px; height: 8px; background: #4ade80; border-radius: 50%;
        box-shadow: 0 0 8px rgba(74, 222, 128, 0.6);
    }

    .chatbot-minimize-btn {
        background: rgba(255,255,255,0.15);
        border: none; color: #fff; width: 24px; height: 24px;
        border-radius: 6px; cursor: pointer; display: flex;
        align-items: center; justify-content: center; transition: 0.2s;
    }
    .chatbot-minimize-btn:hover { background: rgba(255,255,255,0.25); }

    .chatbot-body {
        height: 320px;
        display: flex;
        flex-direction: column;
        background: #0f172a; /* Fondo casi negro para contraste */
    }
    .chatbot-messages {
        flex: 1;
        padding: 15px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 12px;
        scrollbar-width: thin;
        scrollbar-color: #3b82f6 transparent;
    }
    .chatbot-messages::-webkit-scrollbar { width: 5px; }
    .chatbot-messages::-webkit-scrollbar-thumb { background: #3b82f6; border-radius: 10px; }

    /* Bubbles */
    .message { max-width: 85%; display: flex; flex-direction: column; }
    .message.bot { align-self: flex-start; }
    .message.user { align-self: flex-end; }

    .message-content {
        padding: 10px 14px;
        border-radius: 16px;
        font-size: 0.85rem;
        line-height: 1.4;
        word-wrap: break-word;
    }
    
    .message.bot .message-content {
        background: #1e293b;
        color: #e2e8f0; /* Texto claro sobre fondo oscuro */
        border-bottom-left-radius: 4px;
        border: 1px solid rgba(255,255,255,0.05);
    }
    
    .message.user .message-content {
        background: #2563eb;
        color: #ffffff;
        border-bottom-right-radius: 4px;
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
    }

    .message-content strong { color: #38bdf8; margin-right: 4px; }

    .chatbot-input {
        padding: 12px;
        display: flex;
        gap: 8px;
        background: #1e293b;
        border-top: 1px solid rgba(255,255,255,0.05);
    }
    .chatbot-input input {
        flex: 1;
        background: #0f172a;
        border: 1px solid rgba(255,255,255,0.1);
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.85rem;
        color: #fff;
        outline: none;
    }
    .chatbot-input input::placeholder { color: #64748b; }
    .chatbot-input input:focus { border-color: #3b82f6; }

    .chatbot-input button {
        background: #2563eb;
        color: #fff;
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
    }
    .chatbot-input button:hover { background: #1d4ed8; transform: scale(1.05); }

    .chatbot-container.minimized .chatbot-body { display: none; }
    .chatbot-container.minimized { margin-top: 10px; }
    </style>

    <script>
        // Función para mostrar mensajes flash genéricos (llamada desde JS después de una respuesta PHP)
        function showFlashMessage(message, category = 'info', duration = 5000) {
            const container = document.getElementById('flashMessagesContainer');
            if (!container) return;

            // Crear el elemento del mensaje
            const alertDiv = document.createElement('div');
            alertDiv.classList.add('alert', `alert-${category}`, 'alert-dismissible');
            // Generar un ID único si es necesario, o usar uno fijo si solo se muestra uno a la vez
            const alertId = `flash-msg-${Date.now()}`;
            alertDiv.id = alertId;

            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="close" onclick="closeAlert('${alertId}')">&times;</button>
            `;

            container.appendChild(alertDiv);

            // Ocultar automáticamente después de 'duration' milisegundos
            setTimeout(() => {
                closeAlert(alertId);
            }, duration);
        }

        // Función para cerrar un mensaje flash específico
        function closeAlert(alertId) {
            const alert = document.getElementById(alertId);
            if (alert) {
                alert.classList.add('hide');
                // Eliminar el elemento después de la transición
                alert.addEventListener('transitionend', () => alert.remove());
            }
        }

        // --- Lógica para el formulario de Nuevo Paciente ---
        document.addEventListener('DOMContentLoaded', function () {
    const patientForm = document.getElementById('patientForm');
    const formSuccessMessage = document.getElementById('formSuccessMessage');
    const formGeneralError = document.getElementById('formGeneralError');
    const successMessageText = document.getElementById('successMessageText');
    const generalErrorText = document.getElementById('generalErrorText');

    // Manejar el envío del formulario
    patientForm.addEventListener('submit', async function (event) {
        event.preventDefault(); // Evita el envío tradicional del formulario que recarga la página

        // Ocultar mensajes anteriores
        formSuccessMessage.style.display = 'none';
        formGeneralError.style.display = 'none';

        const formData = new FormData(patientForm);

        try {
            const response = await fetch(patientForm.action, {
                method: 'POST',
                body: formData
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json(); // Espera una respuesta JSON del PHP

            if (result.success) {
                // Mostrar mensaje de éxito
                successMessageText.textContent = result.message;
                formSuccessMessage.style.display = 'block';

                // Limpiar el formulario
                patientForm.reset();
            } else {
                // Mostrar errores específicos o generales
                generalErrorText.textContent = result.message || 'Error al guardar el paciente.';
                formGeneralError.style.display = 'block';
            }
        } catch (error) {
            console.error('Error en el envío del formulario:', error);
            generalErrorText.textContent = 'Ocurrió un error de comunicación con el servidor.';
            formGeneralError.style.display = 'block';
        }
    });
});


        // --- Lógica para el panel de Diagnóstico (Paso 1: Seleccionar Paciente) ---

        // Función para cargar pacientes desde el backend PHP
// Función para cargar pacientes desde el backend PHP
async function cargarPacientes(busqueda = '') {
    const patientList = document.getElementById('patientList');
    const step1NextBtn = document.getElementById('step1NextBtn');

    // Deshabilitar el botón "Siguiente" hasta que se seleccione un paciente
    if (step1NextBtn) step1NextBtn.disabled = true;

    try {
        // Mostrar estado de carga
        patientList.innerHTML = `
            <div class="loading-state">
                <i class="fas fa-spinner fa-spin"></i>
                <span>Cargando pacientes...</span>
            </div>
        `;

        // Realizar la solicitud al backend PHP
        const response = await fetch(`get_pacientes.php?search=${encodeURIComponent(busqueda)}`);
        const data = await response.json(); // Espera una respuesta JSON del backend

        // Verificar si la solicitud fue exitosa
        if (!data.success) throw new Error(data.message || 'Error al obtener los datos');

        // Limpiar la lista de pacientes
        patientList.innerHTML = '';

        // Si no se encuentran pacientes
        if (data.pacientes.length === 0) {
            patientList.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-user-slash"></i>
                    <p>No se encontraron pacientes</p>
                    ${busqueda ? `<small>Para: "${busqueda}"</small>` : ''}
                </div>
            `;
            return;
        }

        // Mostrar la lista de pacientes
        data.pacientes.forEach(paciente => {
            const patientItem = document.createElement('div');
            patientItem.className = 'patient-item';
            patientItem.dataset.patientId = paciente.id;

            // Determinar qué avatar mostrar (foto o ícono por defecto)
            let avatarHTML = '';
            if (paciente.foto_base64) {
                avatarHTML = `<img src="${paciente.foto_base64}" alt="${paciente.nombre} ${paciente.apellido}" class="patient-avatar-img">`;
            } else {
                avatarHTML = `<i class="fas fa-user"></i>`;
            }

            patientItem.innerHTML = `
                <div class="patient-avatar">
                    ${avatarHTML}
                </div>
                <div class="patient-info">
                    <h5>${paciente.nombre} ${paciente.apellido}</h5>
                    <p>Cedula:${paciente.cedula} || Edad:${paciente.edad}</p>
                </div>
            `;

            // Evento para seleccionar un paciente
            patientItem.addEventListener('click', function () {
                document.querySelectorAll('.patient-item').forEach(item => {
                    item.classList.remove('selected');
                });
                this.classList.add('selected');
                if (step1NextBtn) step1NextBtn.disabled = false;

                // Guardar el paciente seleccionado para el siguiente paso
                sessionStorage.setItem('selectedPatient', JSON.stringify(paciente));

                // Asignar el ID al campo oculto del formulario de carga de imágenes
                const hiddenPatientId = document.getElementById('hiddenPatientId');
                if (hiddenPatientId) hiddenPatientId.value = paciente.id;
            });

            patientList.appendChild(patientItem);
        });

        // Mostrar estado de sincronización
        const syncStatus = document.createElement('div');
        syncStatus.className = 'sync-status';
        syncStatus.innerHTML = `
            <small>
                <i class="fas fa-check-circle"></i>
                Sincronizado: ${new Date().toLocaleTimeString()}
            </small>
        `;
        patientList.appendChild(syncStatus);

    } catch (error) {
        console.error('Error al obtener pacientes:', error);

        // Mostrar mensaje de error
        patientList.innerHTML = `
            <div class="error-state">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Error al cargar pacientes</p>
                <small>${error.message}</small>
                <button class="btn-retry" onclick="cargarPacientes('${busqueda}')">
                    <i class="fas fa-sync-alt"></i> Reintentar
                </button>
            </div>
        `;
    }
}

// Función para búsqueda en tiempo real
function buscarPacientes() {
    const searchTerm = document.getElementById('patientSearch').value;
    cargarPacientes(searchTerm);
}

// Llamar a cargarPacientes al cargar la página
document.addEventListener('DOMContentLoaded', function () {
    cargarPacientes();

    // Configurar el input de búsqueda para que cargue pacientes en tiempo real
    const patientSearchInput = document.getElementById('patientSearch');
    if (patientSearchInput) {
        patientSearchInput.addEventListener('input', buscarPacientes);
    }
});

        // Función para búsqueda en tiempo real
        function buscarPacientes() {
            const searchTerm = document.getElementById('patientSearch').value;
            cargarPacientes(searchTerm);
        }

        // Cargar pacientes al cargar el panel de diagnóstico (o al cargar la página inicialmente si ese es el panel por defecto)
        document.addEventListener('DOMContentLoaded', function() {
             // Puedes llamar a cargarPacientes() aquí si el panel de diagnóstico es el inicial,
             // o llamarla cuando se activa el panel de diagnóstico.
             // Por ahora, la llamamos al cargar la página para llenar el dashboard count.
             updateTotalPacientesCount(); // Carga el contador inicial

             // Configurar el input de búsqueda para que cargue pacientes en el panel de diagnóstico
             const patientSearchInput = document.getElementById('patientSearch');
             if(patientSearchInput) {
                 patientSearchInput.addEventListener('input', function() {
                     buscarPacientes();
                 });
             }

             // Si el panel de diagnóstico es el que se muestra al inicio, carga la lista:
             if (document.getElementById('diagnosis').classList.contains('active')) {
                  cargarPacientes();
             }
        });

        // Función para actualizar el contador de pacientes en el dashboard
        async function updateTotalPacientesCount() {
             const totalPacientesElement = document.getElementById('totalPacientesCount');
             if (!totalPacientesElement) return;

             try {
                 // La URL ahora apunta a un archivo PHP que solo devuelve el conteo
                 const response = await fetch('get_total_pacientes.php'); // Debes crear este archivo PHP
                 const data = await response.json();

                 if (data.success) {
                     totalPacientesElement.textContent = data.total_pacientes;
                 } else {
                     totalPacientesElement.textContent = 'Error';
                     console.error('Error al obtener el total de pacientes:', data.message);
                 }
             } catch (error) {
                 totalPacientesElement.textContent = 'Error';
                 console.error('Error de comunicación al obtener total de pacientes:', error);
             }
        }


        // --- Lógica para el panel de Diagnóstico (Paso 2: Cargar Imágenes) ---

        document.addEventListener('DOMContentLoaded', function() {
            const uploadForm = document.getElementById('uploadForm');
            const imageUploadInput = document.getElementById('imageUpload');
            const selectImagesBtn = document.getElementById('selectImagesBtn');
            const uploadArea = document.getElementById('uploadArea');
            const imagePreviewArea = document.getElementById('imagePreviewArea');
            const step2NextBtn = document.getElementById('step2NextBtn');


             // Simular clic en el input file al hacer clic en el botón
            if (selectImagesBtn && imageUploadInput) {
                selectImagesBtn.addEventListener('click', function() {
                    imageUploadInput.click();
                });
            }

            // Manejar arrastrar y soltar (Drag and Drop)
            if (uploadArea) {
                uploadArea.addEventListener('dragover', (event) => {
                    event.preventDefault();
                    uploadArea.classList.add('drag-over');
                });

                uploadArea.addEventListener('dragleave', () => {
                    uploadArea.classList.remove('drag-over');
                });

                uploadArea.addEventListener('drop', (event) => {
                    event.preventDefault();
                    uploadArea.classList.remove('drag-over');
                    const files = event.dataTransfer.files;
                    if (files.length > 0) {
                        imageUploadInput.files = files; // Asigna los archivos al input
                        handleFiles(files);
                    }
                });
            }


            // Manejar la selección de archivos (cuando cambia el input file)
            if (imageUploadInput) {
                imageUploadInput.addEventListener('change', function(event) {
                    handleFiles(event.target.files);
                });
            }


            // Función para previsualizar los archivos seleccionados
            function handleFiles(files) {
                imagePreviewArea.innerHTML = ''; // Limpiar previsualizaciones anteriores
                step2NextBtn.disabled = files.length === 0; // Deshabilitar/habilitar botón Siguiente

                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    if (!file.type.startsWith('image/')) {
                        continue; // Saltar si no es una imagen
                    }

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const img = document.createElement('img');
                        img.classList.add('preview-image');
                        img.src = e.target.result;
                        imagePreviewArea.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            }

            //Funcion que sube la radiografia 
            if (uploadForm) {
    uploadForm.addEventListener('submit', async function(event) {
        event.preventDefault();

        const patientId = document.getElementById('hiddenPatientId').value;
        const imageFiles = document.getElementById('imageUpload').files;

        if (!patientId) {
            showFlashMessage('Por favor, selecciona un paciente en el Paso 1.', 'error');
            return;
        }
        if (imageFiles.length === 0) {
            showFlashMessage('Por favor, selecciona al menos una imagen.', 'error');
            return;
        }

        const formData = new FormData();
        formData.append('id_paciente', patientId);
        for (let i = 0; i < imageFiles.length; i++) {
            formData.append('file[]', imageFiles[i]);
        }

        // Mostrar indicador de carga
        const modelActivity = document.getElementById('modelActivity');
        if(modelActivity) modelActivity.style.display = 'block';
        const step2NextBtn = document.getElementById('step2NextBtn');
        if(step2NextBtn) step2NextBtn.disabled = true;

        try {
            const response = await fetch('guardar_radiografia.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            // Ocultar indicador de carga
            if(modelActivity) modelActivity.style.display = 'none';
            if(step2NextBtn) step2NextBtn.disabled = false;

            if (result.success) {
                showFlashMessage(result.message, 'success');
                
                // Limpiar el formulario
                imageUploadInput.value = '';
                imagePreviewArea.innerHTML = '';
                
                // Cambiar al paso 3
                const step3 = document.getElementById('step3');
                if(step3) {
                    document.querySelectorAll('.step').forEach(step => {
                        step.classList.remove('active');
                    });
                    step3.classList.add('active');
                }
                
                // Mostrar resultados si existen
                if (result.diagnosis_results) {
                    displayDiagnosisResults(result.diagnosis_results);
                } else {
                    document.getElementById('analysisResult').innerHTML = 
                        '<p>Imágenes cargadas correctamente. El análisis puede tardar unos minutos.</p>';
                }
            } else {
                showFlashMessage(result.message || 'Error al cargar la radiografía.', 'error');
                console.error('Error del backend:', result.error);
            }
        } catch (error) {
            console.error('Error en el envío:', error);
            if(modelActivity) modelActivity.style.display = 'none';
            if(step2NextBtn) step2NextBtn.disabled = false;
           
        }
    });
}
        });

        // --- Lógica para el panel de Diagnóstico (Paso 3: Resultados del Análisis) ---

         // Esta función mostraría los resultados recibidos del backend PHP en el HTML
        function displayDiagnosisResults(results) {
            const analysisResultDiv = document.getElementById('analysisResult');
            if (!analysisResultDiv || !results) return;

             // Limpiar contenido anterior
             analysisResultDiv.innerHTML = '';

            // Construir el HTML con los resultados (esto es un ejemplo, ajusta según la estructura de 'results')
            let severityClass = 'info'; // Clase por defecto
            if (results.confidence > 0.8) severityClass = 'success';
            else if (results.confidence > 0.6) severityClass = 'moderate';
            else severityClass = 'severe'; // O 'danger', ajusta tus clases CSS


            analysisResultDiv.innerHTML = `
                <div class="result-header">
                    <div class="result-severity" id="resultSeverity" class="${severityClass}">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span id="diagnosisText">${results.diagnosis} (${Math.round(results.confidence * 100)}%)</span>
                    </div>
                    <div class="result-confidence">
                        <span id="confidenceText">Confianza del modelo: ${Math.round(results.confidence * 100)}%</span>
                    </div>
                </div>
                <div class="result-details">
                     <div class="detail-card">
                        <h5><i class="fas fa-chart-pie"></i> Probabilidades de Diagnóstico</h5>
                        <div class="probability-chart">
                            {# Deberías generar estos items dinámicamente si tu backend PHP devuelve probabilidades #}
                            {# Ejemplo simple:
                            <div class="probability-item">
                                <span class="probability-label">${prob.label}</span>
                                <div class="probability-bar-container">
                                    <div class="probability-bar ${prob.class}" style="width: ${prob.percentage}%"></div>
                                    <span class="probability-value">${prob.percentage}%</span>
                                </div>
                            </div>
                            #}
                            <p>Implementar carga dinámica de probabilidades desde el backend.</p>
                        </div>
                    </div>
                     <div class="detail-card">
                        <h5><i class="fas fa-image"></i> Análisis Visual</h5>
                        <div class="image-analysis-container">
                             {# Las imágenes analizadas deben ser generadas por el backend PHP #}
                             <p>Implementar visualización de imágenes analizadas.</p>
                        </div>
                    </div>
                     <div class="detail-card">
                        <h5><i class="fas fa-search-plus"></i> Hallazgos Principales</h5>
                         {# Los hallazgos deben venir del backend PHP #}
                        <ul>
                             <li>Hallazgos principales aquí...</li>
                        </ul>
                    </div>
                </div>
            `;
            // Puedes añadir más lógica aquí para llenar dinámicamente los detalles si el backend PHP proporciona esos datos.
        }


        // --- Lógica de Navegación entre Paneles ---
        document.addEventListener('DOMContentLoaded', function () {
            const menuButtons = document.querySelectorAll('.app-menu .menu-btn');
            const contentPanels = document.querySelectorAll('.content-area .content-panel');
            const pageTitle = document.getElementById('pageTitle');
             const quickActionButtons = document.querySelectorAll('.quick-actions .action-btn');


            // Función para activar un panel específico
function activatePanel(panelId) {
    contentPanels.forEach(panel => {
        panel.classList.remove('active');
    });
    const activePanel = document.getElementById(panelId);
    if (activePanel) {
        activePanel.classList.add('active');
        // Actualizar título de la página
        const panelHeader = activePanel.querySelector('.panel-header h3');
        if (panelHeader) {
            pageTitle.textContent = panelHeader.textContent.replace(/\s*<i[^>]*>.*?<\/i>\s*/g, '').trim(); // Elimina íconos del título
        } else {
            // Títulos por defecto si no hay h3 en el panel
            const defaultTitles = {
                'dashboard': 'Panel Principal',
                'history': 'Historial Clínico',
                'statistics': 'Estadísticas',
                'settings': 'Ajustes',
                'users': 'Usuarios',
                'help': 'Ayuda',
                'new-patient': 'Nuevo Paciente',
                'diagnosis': 'Diagnóstico Periodontal'
            };
            pageTitle.textContent = defaultTitles[panelId] || 'Panel';
        }

        // Lógica adicional al activar ciertos paneles
        if (panelId === 'diagnosis') {
            // Al activar el panel de diagnóstico, cargar la lista de pacientes (si no está ya cargada o si se necesita refrescar)
            cargarPacientes();
            // Asegurarse de que el primer paso (step1) esté activo al entrar al diagnóstico
            activateStep('step1');
        }
        if (panelId === 'dashboard') {
            // Al activar el dashboard, actualizar el conteo de pacientes
            updateTotalPacientesCount();
        }
        // Lógica para reiniciar el panel de búsqueda de radiografías
        if (panelId === 'search-radiography') {
            // Limpiar paciente seleccionado
            sessionStorage.removeItem('selectedPatient');
            // Reiniciar pasos
            document.getElementById('searchStep1').classList.add('active');
            document.getElementById('searchStep2').classList.remove('active');
            // Deshabilitar botón "Siguiente"
            document.getElementById('searchStep1NextBtn').disabled = true;
            // Limpiar búsqueda
            document.getElementById('radiographyPatientSearch').value = '';
            // Volver a cargar la lista de pacientes
            if (typeof buscarPacientesRadiografias === 'function') {
                buscarPacientesRadiografias();
            }
            // Limpiar la lista de radiografías
            document.getElementById('radiographyList').innerHTML = '';
        }
    }
}
             // Función para activar un paso específico dentro del panel de diagnóstico
            function activateStep(stepId) {
                 const steps = document.querySelectorAll('#diagnosis .diagnosis-steps .step');
                 steps.forEach(step => step.classList.remove('active'));
                 const activeStep = document.getElementById(stepId);
                 if (activeStep) {
                      activeStep.classList.add('active');
                 }
            }


            // Asignar eventos a los botones del menú lateral
            menuButtons.forEach(button => {
                button.addEventListener('click', function() {
                    menuButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    const targetPanelId = this.dataset.panel;
                    if (targetPanelId) {
                       activatePanel(targetPanelId);
                    }
                });
            });

             // Asignar eventos a los botones de acciones rápidas en la barra superior
             quickActionButtons.forEach(button => {
                 const targetPanelId = button.dataset.panel;
                 if (targetPanelId) {
                     button.addEventListener('click', function() {
                          // Desactivar el botón activo del menú lateral (opcional, dependiendo del diseño)
                          menuButtons.forEach(btn => btn.classList.remove('active'));
                          // Podrías añadir una clase 'active' al botón de acción rápida si quisieras
                          activatePanel(targetPanelId);

                           // Lógica específica para acciones rápidas que van a un paso concreto (ej: Nuevo Diagnóstico -> Paso 1)
                           if (targetPanelId === 'diagnosis') {
                                activateStep('step1'); // Asegurarse de ir al paso 1 del diagnóstico
                           }
                     });
                 }
             });


            // Lógica de navegación entre pasos dentro del panel de diagnóstico
            document.querySelectorAll('.diagnosis-steps .btn-next').forEach(button => {
                button.addEventListener('click', function() {
                    const nextStepId = this.dataset.next;
                     if (nextStepId) {
                         activateStep(nextStepId);
                     }
                });
            });

             document.querySelectorAll('.diagnosis-steps .btn-prev').forEach(button => {
                 button.addEventListener('click', function() {
                     const prevStepId = this.dataset.prev;
                      if (prevStepId) {
                         activateStep(prevStepId);
                      }
                 });
             });


            // Activar el panel inicial (dashboard por defecto)
            activatePanel('dashboard');

            // Redirigir a un paso específico si hay un hash en la URL (ej: #diagnosis-step2)
             // Esto es una adaptación de tu lógica Flask para URL params
             const hash = window.location.hash.substring(1); // Get hash without the #
             if (hash) {
                 const parts = hash.split('-');
                 if (parts.length === 2 && parts[0] === 'diagnosis') {
                      const step = parts[1];
                      activatePanel('diagnosis');
                      activateStep(`step${step}`);
                 } else if (document.getElementById(hash)) {
                     // Si el hash corresponde a un panel, activarlo
                      activatePanel(hash);
                 }
             }

              // Manejar la función closeAlert para los mensajes flash dinámicos (si los usas)
              // La definición ya está al inicio del script
            // --- Lógica Perfil de Especialista Joya ---
            const userProfileTrigger = document.getElementById('userProfileTrigger');
            const avatarTrigger = document.getElementById('avatarTrigger');
            const doctorPhotoInput = document.getElementById('doctorPhotoInput');
            const userAvatarSidebar = document.getElementById('userAvatarSidebar');
            
            if (userProfileTrigger) {
                userProfileTrigger.addEventListener('click', function(e) {
                    if (!e.target.closest('#avatarTrigger')) {
                        activatePanel('settings');
                        const doctorCard = document.getElementById('doctorSettingsCard');
                        if (doctorCard) {
                            setTimeout(() => {
                                doctorCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                doctorCard.style.ring = "2px solid var(--holographic-blue)";
                                doctorCard.style.boxShadow = "0 0 20px rgba(0, 242, 254, 0.2)";
                                setTimeout(() => { 
                                    doctorCard.style.ring = "none";
                                    doctorCard.style.boxShadow = "";
                                }, 2000);
                            }, 300);
                        }
                    }
                });
            }

            if (avatarTrigger) {
                avatarTrigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    doctorPhotoInput.click();
                });
            }

            if (doctorPhotoInput) {
                doctorPhotoInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            userAvatarSidebar.src = e.target.result;
                            if(window.showToast) window.showToast("Previsualizando nueva foto. No olvides guardar cambios.", "info");
                        }
                        reader.readAsDataURL(this.files[0]);
                    }
                });
            }

            const inputDoctorName = document.getElementById('inputDoctorName');
            const inputDoctorRole = document.getElementById('inputDoctorRole');
            const userNameSidebar = document.getElementById('userNameSidebar');
            const userRoleSidebar = document.getElementById('userRoleSidebar');

            if (inputDoctorName && userNameSidebar) {
                inputDoctorName.addEventListener('input', function() {
                    userNameSidebar.textContent = this.value || "Especialista";
                });
            }
            if (inputDoctorRole && userRoleSidebar) {
                inputDoctorRole.addEventListener('input', function() {
                    userRoleSidebar.textContent = this.value || "Rol";
                });
            }

            const btnSaveDoctorInfo = document.getElementById('btnSaveDoctorInfo');
            if (btnSaveDoctorInfo) {
                btnSaveDoctorInfo.addEventListener('click', function() {
                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
                    this.disabled = true;
                    
                    setTimeout(() => {
                        this.innerHTML = '<i class="fas fa-check"></i> Perfil Actualizado';
                        this.style.background = '#00e676';
                        this.disabled = false;
                        if(window.showToast) window.showToast("Datos del especialista actualizados correctamente ✨", "success");
                        
                        setTimeout(() => {
                            this.innerHTML = originalHTML;
                            this.style.background = '';
                        }, 2000);
                    }, 1000);
                });
            }
        });


        // --- Lógica para el indicador de mensajes flash originales de Flask (ya no serán generados por Flask) ---
        // Este código solo tiene sentido si PHP genera HTML similar a Flask.
         document.addEventListener('DOMContentLoaded', function () {
             // Ocultar los mensajes flash después de un tiempo si existen (asumiendo que PHP los genera inicialmente)
             document.querySelectorAll('.flash-messages .alert').forEach(alert => {
                 // Asignar un ID único si no lo tienen (útil si hay varios)
                 if (!alert.id) {
                     alert.id = `flash-msg-${Date.now()}-${Math.random().toString(16).slice(2)}`;
                 }
                 setTimeout(() => {
                     closeAlert(alert.id); // Usar la función closeAlert definida arriba
                 }, 5000); // Ocultar después de 5 segundos

                 // Asignar evento al botón de cierre (si no está ya asignado en el HTML PHP)
                 const closeBtn = alert.querySelector('.close');
                 if (closeBtn && !closeBtn.dataset.listenerAttached) {
                     closeBtn.dataset.listenerAttached = 'true'; // Prevenir duplicados
                     closeBtn.addEventListener('click', function() {
                          closeAlert(alert.parentElement.id); // Cerrar el padre
                     });
                 }
             });
         });


        // --- Script app.js original (asegúrate de que sus funciones se integran o adaptan) ---
        // <script src="js/app.js"></script>
 

    </script>


<script>// script del chat bot 
document.addEventListener('DOMContentLoaded', function () {
    const chatbotInput = document.getElementById('chatbotInput');
    const chatbotSendBtn = document.getElementById('chatbotSendBtn');
    const chatbotMessages = document.getElementById('chatbotMessages');

    function addMessage(content, sender = 'bot') {
    const message = document.createElement('div');
    message.classList.add('message', sender);

    // Permitir contenido HTML en las respuestas del bot
    if (sender === 'bot') {
        message.innerHTML = content; // Renderizar como HTML
    } else {
        message.textContent = content; // Renderizar como texto plano
    }

    const chatbotMessages = document.getElementById('chatbotMessages');
    chatbotMessages.appendChild(message);
    chatbotMessages.scrollTop = chatbotMessages.scrollHeight; // Desplazar hacia abajo
}

async function sendMessage() {
    const question = chatbotInput.value.trim();
    if (!question) return;

    // Mostrar el mensaje del usuario
    addMessage(question, 'user');
    chatbotInput.value = '';

    // Enviar la pregunta al backend
    try {
        const response = await fetch('chatbot.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ question })
        });

        const data = await response.json();
        if (data.success) {
            addMessage(data.response, 'bot');
        } else {
            addMessage('Lo siento, ocurrió un error al procesar tu pregunta.', 'bot');
        }
    } catch (error) {
        console.error('Error al enviar la pregunta:', error);
        addMessage('Lo siento, no pude conectar con el servidor.', 'bot');
    }
}
    chatbotSendBtn.addEventListener('click', sendMessage);
    chatbotInput.addEventListener('keypress', function (event) {
        if (event.key === 'Enter') {
            sendMessage();
        }
    });
}); 
document.addEventListener('DOMContentLoaded', function () {
    const chatbotContainer = document.getElementById('chatbotContainer');
    const chatbotBody = document.getElementById('chatbotBody');
    const chatbotMinimizeBtn = document.getElementById('chatbotMinimizeBtn');

    chatbotMinimizeBtn.addEventListener('click', function () {
        if (chatbotBody.classList.contains('minimized')) {
            chatbotBody.classList.remove('minimized');
            chatbotMinimizeBtn.textContent = '-';
        } else {
            chatbotBody.classList.add('minimized');
            chatbotMinimizeBtn.textContent = '+';
        }
    });
});</script>
    



    
<script>
    // Script para la búsqueda y gestión de radiografías
    document.addEventListener('DOMContentLoaded', function () {
        const searchStep1NextBtn = document.getElementById('searchStep1NextBtn');
        const radiographyPatientList = document.getElementById('radiographyPatientList');
        const radiographyList = document.getElementById('radiographyList');

        // Función para cargar pacientes
async function buscarPacientesRadiografias(busqueda = '') {
    try {
        radiographyPatientList.innerHTML = `
            <div class="loading-state">
                <i class="fas fa-spinner fa-spin"></i>
                <span>Cargando pacientes...</span>
            </div>
        `;

        const response = await fetch(`get_pacientes.php?search=${encodeURIComponent(busqueda)}`);
        const data = await response.json();

        if (!data.success) throw new Error(data.message || 'Error al obtener los datos');

        radiographyPatientList.innerHTML = '';

        if (data.pacientes.length === 0) {
            radiographyPatientList.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-user-slash"></i>
                    <p>No se encontraron pacientes</p>
                    ${busqueda ? `<small>Para: "${busqueda}"</small>` : ''}
                </div>
            `;
            return;
        }

        data.pacientes.forEach(paciente => {
            const patientItem = document.createElement('div');
            patientItem.className = 'patient-item';
            patientItem.dataset.patientId = paciente.id;

            // Determinar qué avatar mostrar (foto o ícono por defecto)
            let avatarHTML = '';
            if (paciente.foto_base64) {
                avatarHTML = `<img src="${paciente.foto_base64}" alt="${paciente.nombre} ${paciente.apellido}" class="patient-avatar-img">`;
            } else {
                avatarHTML = `<i class="fas fa-user"></i>`;
            }

            patientItem.innerHTML = `
                <div class="patient-avatar">
                    ${avatarHTML}
                </div>
                <div class="patient-info">
                    <h5>${paciente.nombre} ${paciente.apellido}</h5>
                    <p>Cédula: ${paciente.cedula} || Edad: ${paciente.edad}</p>
                </div>
            `;

            patientItem.addEventListener('click', function () {
                document.querySelectorAll('.patient-item').forEach(item => item.classList.remove('selected'));
                this.classList.add('selected');
                searchStep1NextBtn.disabled = false;

                sessionStorage.setItem('selectedPatient', JSON.stringify(paciente));
            });

            radiographyPatientList.appendChild(patientItem);
        });
    } catch (error) {
        console.error('Error al cargar pacientes:', error);
        radiographyPatientList.innerHTML = `
            <div class="error-state">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Error al cargar pacientes</p>
                <small>${error.message}</small>
            </div>
        `;
    }
}
        // --- FUNCIONES CLAVE AGREGADAS PARA LA ELIMINACIÓN ---

        // Función para enviar la petición de eliminación al servidor
        async function eliminarRadiografia(id) {
            try {
                const res = await fetch('delete_radiografia.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `id_radiografia=${id}`
                });
                const data = await res.json();
                alert(data.message);
                return data.success;
            } catch (error) {
                console.error('Error al eliminar radiografía:', error);
                alert('Error al intentar eliminar la radiografía.');
                return false;
            }
        }

        // Función para cargar y mostrar radiografías (MODIFICADA)
        async function cargarRadiografias(page = 1) {
            const selectedPatient = JSON.parse(sessionStorage.getItem('selectedPatient'));
            if (!selectedPatient) return;

            const radiografiasPorPagina = 8;
            let radiografias = [];

            try {
                radiographyList.innerHTML = `
                    <div class="loading-state">
                        <i class="fas fa-spinner fa-spin"></i>
                        <span>Cargando radiografías...</span>
                    </div>
                `;

                const response = await fetch(`get_radiografias.php?id_paciente=${selectedPatient.id}`);
                const data = await response.json();

                if (!data.success) throw new Error(data.message || 'Error al obtener las radiografías');

                radiographyList.innerHTML = '';

                if (data.radiografias.length === 0) {
                    radiographyList.innerHTML = `
                        <div class="empty-state">
                            <i class="fas fa-folder-open"></i>
                            <p>No se encontraron radiografías para este paciente</p>
                        </div>
                    `;
                    return;
                }

                radiografias = data.radiografias;

                // Calcular paginación
                const totalPaginas = Math.ceil(radiografias.length / radiografiasPorPagina);
                const inicio = (page - 1) * radiografiasPorPagina;
                const fin = inicio + radiografiasPorPagina;
                const radiografiasPagina = radiografias.slice(inicio, fin);

                // Crear galería de radiografías
                const gallery = document.createElement('div');
                gallery.className = 'radiography-gallery';

                radiografiasPagina.forEach(radiografia => {
                    const radiographyItem = document.createElement('div');
                    radiographyItem.className = 'radiography-item';

                    // CAMBIO CLAVE: Agregamos el botón de eliminar
                    radiographyItem.innerHTML = `
                        <div class="radiography-thumbnail">
                            <img src="${radiografia.ruta_archivo}" alt="Radiografía ID: ${radiografia.id_radiografia}" />
                        </div>
<div class="radiography-info">
    <h5>Radiografía ID: ${radiografia.id_radiografia}</h5>
    <p>Fecha: ${radiografia.fecha_subida}</p>
    <button class="view-btn radiography-action-btn" data-url="${radiografia.ruta_archivo}"><i class="fas fa-search-plus"></i>Ver</button>
    <button class="download-btn radiography-action-btn" data-url="${radiografia.ruta_archivo}"><i class="fas fa-download"></i> Descargar</button>
    <button class="delete-btn radiography-action-btn" data-id="${radiografia.id_radiografia}"><i class="fas fa-trash-alt"></i>Eliminar</button>
</div>
                    `;

                    // Agregar eventos a los botones
                    radiographyItem.querySelector('.view-btn').addEventListener('click', function () {
                        const imageUrl = this.dataset.url;
                        window.open(imageUrl, '_blank');
                    });

                    radiographyItem.querySelector('.download-btn').addEventListener('click', function () {
                        const imageUrl = this.dataset.url;
                        const link = document.createElement('a');
                        link.href = imageUrl;
                        link.download = `Radiografia_${radiografia.id_radiografia}.jpg`;
                        link.click();
                    });

                    // ASIGNAMOS EL EVENTO AL NUEVO BOTÓN DE ELIMINAR
                    radiographyItem.querySelector('.delete-btn').addEventListener('click', async function () {
                        const idRadiografiaAEliminar = this.dataset.id;
                        if (confirm('¿Estás seguro de que quieres eliminar esta radiografía? Esta acción es irreversible.')) {
                            const exito = await eliminarRadiografia(idRadiografiaAEliminar);
                            if (exito) {
                                // Si se eliminó con éxito, recargamos la lista para actualizar la vista
                                cargarRadiografias(page);
                            }
                        }
                    });

                    gallery.appendChild(radiographyItem);
                });

                radiographyList.appendChild(gallery);

                // ... (tu código de paginación existente) ...
                if (totalPaginas > 1) {
                    const pagination = document.createElement('div');
                    pagination.style.display = 'flex';
                    pagination.style.justifyContent = 'center';
                    pagination.style.gap = '8px';
                    pagination.style.margin = '18px 0';

                    for (let i = 1; i <= totalPaginas; i++) {
                        const pageBtn = document.createElement('button');
                        pageBtn.textContent = i;
                        pageBtn.className = 'btn btn-secondary';
                        if (i === page) {
                            pageBtn.style.background = '#007bff';
                            pageBtn.style.color = '#fff';
                        }
                        pageBtn.addEventListener('click', () => cargarRadiografias(i));
                        pagination.appendChild(pageBtn);
                    }
                    radiographyList.appendChild(pagination);
                }

            } catch (error) {
                console.error('Error al cargar radiografías:', error);
                radiographyList.innerHTML = `
                    <div class="error-state">
                        <i class="fas fa-exclamation-triangle"></i>
                        <p>Error al cargar radiografías</p>
                        <small>${error.message}</small>
                    </div>
                `;
            }
        }

        // Navegación entre pasos
        searchStep1NextBtn.addEventListener('click', function () {
            cargarRadiografias(1); // Siempre inicia en la página 1
            document.getElementById('searchStep1').classList.remove('active');
            document.getElementById('searchStep2').classList.add('active');
        });

        document.querySelectorAll('.btn-prev').forEach(button => {
            button.addEventListener('click', function () {
                document.getElementById('searchStep1').classList.add('active');
                document.getElementById('searchStep2').classList.remove('active');
            });
        });

        // Cargar pacientes al iniciar
        buscarPacientesRadiografias();

        // Configurar búsqueda en tiempo real
        const radiographyPatientSearch = document.getElementById('radiographyPatientSearch');
        if (radiographyPatientSearch) {
            radiographyPatientSearch.addEventListener('input', function () {
                buscarPacientesRadiografias(this.value);
            });
        }
        // Minimizar/Maximizar Chatbot
        const chatbotContainer = document.getElementById('chatbotContainer');
        const chatbotHeader = document.querySelector('.chatbot-header');
        
        if (chatbotHeader && chatbotContainer) {
            chatbotHeader.addEventListener('click', function() {
                chatbotContainer.classList.toggle('minimized');
                const btn = document.getElementById('chatbotMinimizeBtn');
                if (chatbotContainer.classList.contains('minimized')) {
                    btn.innerHTML = '<i class="fas fa-plus"></i>';
                } else {
                    btn.innerHTML = '<i class="fas fa-minus"></i>';
                }
            });
        }
    });
</script>





<!-- Aquí esta script de eliminar radiografia -->
<script> $(document).ready(function() {

    // Función que carga y muestra las radiografías de un paciente.
    function cargarRadiografias(id_paciente) {
        // Mostrar un mensaje de "cargando"
        $('#radiography-list-container').html('<p>Cargando radiografías...</p>');

        $.ajax({
            url: 'get_radiografias.php',
            method: 'GET',
            data: { id_paciente: id_paciente },
            success: function(response) {
                // Verificar si la respuesta fue exitosa
                if (response.success) {
                    const radiografias = response.radiografias;

                    if (radiografias.length > 0) {
                        let htmlLista = '<h2>Selecciona la radiografía a eliminar:</h2><ul>';
                        radiografias.forEach(function(radio) {
                            // Usar 'data-radio-id' para guardar el ID en el HTML
                            htmlLista += `<li data-radio-id="${radio.id_radiografia}">`;
                            htmlLista += `<a href="${radio.ruta_archivo}" target="_blank">`;
                            htmlLista += `Radiografía del ${radio.fecha_subida}`;
                            htmlLista += `</a>`;
                            // Botón de eliminar con una clase específica
                            htmlLista += `<button class="delete-btn btn btn-danger"><i class="fas fa-trash-alt"></i> Eliminar</button></li>`;
                        });
                        htmlLista += '</ul>';
                        $('#radiography-list-container').html(htmlLista);
                        
                        // Asignar el evento click a los botones de eliminar recién creados
                        adjuntarEventosEliminar();
                    } else {
                        $('#radiography-list-container').html('<p>No se encontraron radiografías para este paciente.</p>');
                    }
                } else {
                    $('#radiography-list-container').html(`<p>Error: ${response.message}</p>`);
                }
            },
            error: function() {
                $('#radiography-list-container').html('<p>Error al cargar la lista de radiografías.</p>');
            }
        });
    }

    // Función que maneja la lógica de eliminación al hacer clic en un botón.
    function adjuntarEventosEliminar() {
        $('.delete-btn').on('click', function() {
            // Obtener el ID de la radiografía del atributo 'data-radio-id'
            const idRadiografiaAEliminar = $(this).closest('li').data('radio-id');
            
            if (confirm('¿Estás seguro de que quieres eliminar esta radiografía?')) {
                // Llamada AJAX al nuevo archivo PHP
                $.ajax({
                    url: 'delete_radiografia.php',
                    method: 'POST',
                    data: { id_radiografia: idRadiografiaAEliminar },
                    success: function(response) {
                        alert(response.message);
                        if (response.success) {
                            // Si la eliminación fue exitosa, quitar el elemento de la lista
                            $(`li[data-radio-id="${idRadiografiaAEliminar}"]`).remove();
                        }
                    },
                    error: function() {
                        alert('Error al eliminar la radiografía.');
                    }
                });
            }
        });
    }

    // Ejemplo de cómo podrías llamar a la función.
    // **Debes adaptar esto a tu lógica para seleccionar pacientes.**
    // Por ejemplo, al hacer clic en el nombre de un paciente en tu lista de búsqueda.
    // Supongamos que tienes un botón con el id 'seleccionarPacienteBtn' que inicia el proceso
    $('#seleccionarPacienteBtn').on('click', function() {
        const idDelPaciente = /* Aquí obtienes el ID del paciente seleccionado */
        cargarRadiografias(idDelPaciente);
    });
});</script>


</body>
</html>