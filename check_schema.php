<?php
include 'conexion.php';
$result = $conn->query("SELECT * FROM diagnostico LIMIT 1");
if ($result) {
    print_r($result->fetch_assoc());
} else {
    echo "Error: " . $conn->error;
}
?>
