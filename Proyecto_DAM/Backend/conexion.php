<?php
// Configuración de la base de datos Azure
$serverName = "servidor-emocional-daniel-v1.database.windows.net,1433";
$database = "db_emocional";
$username = "daniel_admin";
$password = "Proyecto2026!";

try {
    // Usamos PDO porque es más seguro y moderno
    $conn = new PDO("sqlsrv:server=$serverName;Database=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Si falla, nos dirá por qué (solo para desarrollo)
    die("Error de conexión: " . $e->getMessage());
}
?>