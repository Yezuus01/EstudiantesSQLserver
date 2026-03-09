<?php
session_start();
// Protección de seguridad
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }

$serverName = "(local)\SQLEXPRESS";
$database = "udesdb";

try {
    $conn = new PDO("sqlsrv:server=$serverName;Database=$database", "", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta adaptada a la estructura de tu tabla estudiantes
    $query = "SELECT id_estudiante, nombres, apellido_paterno, apellido_materno, ci, rude, direccion, fecha_de_nacimiento 
              FROM estudiantes ORDER BY id_estudiante ASC";
    $resultado = $conn->query($query);

} catch (PDOException $e) {
    die("Error en la consulta: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Estudiantes</title>
    <link rel="stylesheet" href="misestilos.css">
</head>
<body>
    <h2>Listado de Estudiantes</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombres</th>        
            <th>A. Paterno</th>
            <th>A. Materno</th>
            <th>CI</th>
            <th>RUDE</th>
            <th>Dirección</th>
            <th>Nacimiento</th>
        </tr>        
        <?php
        while($fila = $resultado->fetch(PDO::FETCH_ASSOC)){
            echo "<tr>";
            echo "<td>".$fila['id_estudiante']."</td>";
            echo "<td>".$fila['nombres']."</td>";
            echo "<td>".$fila['apellido_paterno']."</td>";
            echo "<td>".$fila['apellido_materno']."</td>";
            echo "<td>".$fila['ci']."</td>";
            echo "<td>".$fila['rude']."</td>";
            echo "<td>".$fila['direccion']."</td>";
            echo "<td>".$fila['fecha_de_nacimiento']."</td>";
            echo "</tr>";
        }
        ?> 
    </table>
    <div class="enlace-container">
        <a href="index.php">Volver al Dashboard</a>
    </div>
</body> 
</html>