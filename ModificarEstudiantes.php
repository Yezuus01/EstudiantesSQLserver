<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }

$serverName = "(local)\SQLEXPRESS";
$database = "udesdb";

try {
    $conn = new PDO("sqlsrv:server=$serverName;Database=$database", "", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $mostrar_lista = TRUE;
    $mensaje = "";

    // 1. Lógica de Actualización
    if (isset($_POST['guardar'])) {
        $sql_update = "UPDATE estudiantes SET nombres=?, apellido_paterno=?, apellido_materno=?, ci=?, rude=?, direccion=?, fecha_de_nacimiento=? WHERE id_estudiante=?";
        $stmt = $conn->prepare($sql_update);
        $stmt->execute([
            $_POST['nombres'], $_POST['apellido_paterno'], $_POST['apellido_materno'], 
            $_POST['ci'], $_POST['rude'], $_POST['direccion'], $_POST['fecha_de_nacimiento'], $_POST['id_estudiante']
        ]);
        $mensaje = "Estudiante actualizado correctamente.";
    }

    // 2. Lógica para buscar el estudiante a editar
    if (isset($_POST['modificar']) && isset($_POST['ids']) && count($_POST['ids']) == 1) {
        $id_editar = $_POST['ids'][0];
        $stmt_buscar = $conn->prepare("SELECT * FROM estudiantes WHERE id_estudiante = ?");
        $stmt_buscar->execute([$id_editar]);
        $estudiante = $stmt_buscar->fetch(PDO::FETCH_ASSOC);

        if ($estudiante) {
            $mostrar_lista = false;
        } else {
            $mensaje = "Error al recuperar los datos.";
        }
    }

    // 3. Lógica del Buscador y Listado
    $where = "";
    $params = [];
    if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
        $busqueda = "%" . $_GET['buscar'] . "%";
        $where = "WHERE nombres LIKE ? OR apellido_paterno LIKE ? OR rude LIKE ?";
        $params = [$busqueda, $busqueda, $busqueda];
    }

    $sql_lista = "SELECT * FROM estudiantes $where ORDER BY id_estudiante ASC";
    $stmt_lista = $conn->prepare($sql_lista);
    $stmt_lista->execute($params);

} catch (PDOException $e) {
    $mensaje = "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Estudiante</title>
    <link rel="stylesheet" href="misestilos.css">
</head>
<body>
    <h2>Modificar Estudiante</h2>
    <?php if ($mensaje): ?> <p style="color:blue; font-weight: bold; text-align:center;"><?php echo $mensaje; ?></p> <?php endif; ?>

    <?php if (!$mostrar_lista && isset($estudiante)): ?>
        <form method="post" action="ModificarEstudiantes.php">
            <input type="hidden" name="id_estudiante" value="<?php echo $estudiante['id_estudiante']; ?>">
            <label>Nombres</label><input type="text" name="nombres" value="<?php echo $estudiante['nombres']; ?>" required>
            <label>Apellido Paterno</label><input type="text" name="apellido_paterno" value="<?php echo $estudiante['apellido_paterno']; ?>" required>
            <label>Apellido Materno</label><input type="text" name="apellido_materno" value="<?php echo $estudiante['apellido_materno']; ?>" required>
            <label>CI</label><input type="text" name="ci" value="<?php echo $estudiante['ci']; ?>" required>
            <label>RUDE</label><input type="text" name="rude" value="<?php echo $estudiante['rude']; ?>" required>
            <label>Dirección</label><input type="text" name="direccion" value="<?php echo $estudiante['direccion']; ?>" required>
            <label>Fecha de Nacimiento</label><input type="date" name="fecha_de_nacimiento" value="<?php echo $estudiante['fecha_de_nacimiento']; ?>" required>
            
            <input type="submit" name="guardar" value="Guardar Cambios">
            <a href="ModificarEstudiantes.php"><button type="button" style="background:#cc0000;">Cancelar</button></a>
        </form>
    <?php else: ?>
        <form method="get" action="ModificarEstudiantes.php">
            <input type="text" name="buscar" placeholder="Buscar por nombre o RUDE...">
            <input type="submit" value="Buscar">
        </form>
        <br>
        <form method="post" action="ModificarEstudiantes.php">
            <table>
                <tr><th>Sel</th><th>ID</th><th>Nombres</th><th>A. Paterno</th><th>RUDE</th><th>CI</th></tr>
                <?php while ($col = $stmt_lista->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><input type="checkbox" name="ids[]" value="<?php echo $col['id_estudiante']; ?>"></td>
                        <td><?php echo $col['id_estudiante']; ?></td>
                        <td><?php echo $col['nombres']; ?></td>
                        <td><?php echo $col['apellido_paterno']; ?></td>
                        <td><?php echo $col['rude']; ?></td>
                        <td><?php echo $col['ci']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
            <br>
            <input type="submit" name="modificar" value="Modificar Seleccionado">
        </form>
    <?php endif; ?>
</body>
</html>