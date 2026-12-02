<?php
// get_paciente_photo.php

include "conexion.php";

// Provide a default placeholder image path
$placeholderPath = 'img/default-avatar.png'; // Make sure you have a default avatar image at this path

try {
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        // If no valid ID is provided, serve the placeholder
        header('Content-Type: image/png');
        readfile($placeholderPath);
        exit;
    }

    $idPaciente = intval($_GET['id']);
    
    $query = "SELECT fotografia_paciente FROM paciente WHERE id_paciente = ? AND fotografia_paciente IS NOT NULL";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $idPaciente);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($fotografia);
        $stmt->fetch();
        
        // IMPORTANT: Set the correct content type header before outputting the image
        header("Content-Type: image/jpeg"); // Assuming photos are JPG. Change to image/png if needed.
        echo $fotografia;

    } else {
        // If patient has no photo, serve the placeholder
        header('Content-Type: image/png');
        readfile($placeholderPath);
    }
    
    $stmt->close();

} catch (Exception $e) {
    // If any error occurs, serve the placeholder to prevent broken images
    header('Content-Type: image/png');
    readfile($placeholderPath);
} finally {
    $conn->close();
}
?>