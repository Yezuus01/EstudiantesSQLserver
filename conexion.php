<?php
$serverName = "(local)\SQLEXPRESS";
$database = "udesdb";

try {
    // Usamos PDO para una conexión más robusta
    $conn = new PDO("sqlsrv:server=$serverName;Database=$database", "", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // echo "¡Conexión exitosa usando PDO!";
    
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>