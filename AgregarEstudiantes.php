<?php
$serverName = "(local)\SQLEXPRESS";
$database = "udesdb";
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $conn = new PDO("sqlsrv:server=$serverName;Database=$database", "", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Preparamos la consulta incluyendo 'rude' y 'fecha_de_nacimiento'
        $sql = "INSERT INTO estudiantes (nombres, apellido_paterno, apellido_materno, ci, rude, direccion, fecha_de_nacimiento) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $_POST['nombres'], 
            $_POST['apellido_paterno'], 
            $_POST['apellido_materno'], 
            $_POST['ci'], 
            $_POST['rude'],
            $_POST['direccion'],
            $_POST['fecha_de_nacimiento']
        ]);

        $mensaje = "<p style='color:green; font-weight:bold;'>Estudiante agregado correctamente.</p>";

    } catch (PDOException $e) {
        $mensaje = "<p style='color:red;'>Error al insertar: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Estudiante</title>
    <link rel="stylesheet" href="misestilos.css">
</head>
<body>
    <h2>Adicionar Nuevo Estudiante</h2>
    <?php echo $mensaje; ?>
    
    <form method="post" action="AgregarEstudiantes.php">
        <label>Nombres:</label>
        <input type="text" name="nombres" required>

        <label>Apellido Paterno:</label>
        <input type="text" name="apellido_paterno" required>

        <label>Apellido Materno:</label>
        <input type="text" name="apellido_materno" required>

        <label>CI:</label>
        <input type="text" name="ci" required>

        <label>RUDE:</label>
        <input type="text" name="rude" required>

        <label>Dirección:</label>
        <input type="text" name="direccion" required>

        <label>Fecha de Nacimiento:</label>
        <input type="date" name="fecha_de_nacimiento" required>

        <input type="submit" value="Adicionar Estudiante">
    </form>
    
    <br>
    <div class="enlace-container">
        <a href="ListarEstudiantes.php">Ver lista de Estudiantes</a>
    </div>
</body>
</html>