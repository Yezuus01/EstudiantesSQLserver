<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }

$serverName = "(local)\SQLEXPRESS";
$database = "udesdb";
$mensaje = "";

try {
    $conn = new PDO("sqlsrv:server=$serverName;Database=$database", "", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Lógica de eliminación
    if (isset($_POST['eliminar']) && isset($_POST['id'])) {
        $ids_a_eliminar = $_POST['id'];
        $placeholders = implode(',', array_fill(0, count($ids_a_eliminar), '?'));
        
        $sql_delete = "DELETE FROM estudiantes WHERE id_estudiante IN ($placeholders)";
        $stmt_delete = $conn->prepare($sql_delete);
        $stmt_delete->execute($ids_a_eliminar);
        
        $mensaje = "<p style='color:green; font-weight:bold;'>Registros de estudiantes eliminados correctamente.</p>";
    }

    // Lógica de búsqueda
    $where = "";
    $busqueda = "";
    $params = [];
    if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
        $busqueda = $_GET['buscar'];
        $where = "WHERE nombres LIKE ? OR apellido_paterno LIKE ? OR apellido_materno LIKE ? OR rude LIKE ?";
        $params = ["%$busqueda%", "%$busqueda%", "%$busqueda%", "%$busqueda%"];
    }

    $sql = "SELECT * FROM estudiantes $where";
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);

} catch (PDOException $e) {
    $mensaje = "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Estudiantes</title>
    <link rel="stylesheet" href="misestilos.css">
    <script>
        function seleccionarTodos(source) {
            checkboxes = document.getElementsByName('id[]');
            for(var i=0, n=checkboxes.length; i<n; i++) {
                checkboxes[i].checked = source.checked;
            }
        }
    </script>
</head>
<body>
    <h2>Eliminar Estudiantes</h2>
    <?php echo $mensaje; ?>

    <form method="get" action="EliminarEstudiantes.php">
        <input type="text" name="buscar" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por nombre, apellido o RUDE...">
        <input type="submit" value="Buscar">
        <a href="EliminarEstudiantes.php"><button type="button">Ver Todos</button></a>
    </form>
    <br>

    <form method="post" action="EliminarEstudiantes.php">
        <table>
            <tr>
                <th><input type="checkbox" onClick="seleccionarTodos(this)"></th>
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
            while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td><input type='checkbox' name='id[]' value='" . $fila['id_estudiante'] . "'></td>";
                echo "<td>" . $fila['id_estudiante'] . "</td>";
                echo "<td>" . $fila['nombres'] . "</td>";
                echo "<td>" . $fila['apellido_paterno'] . "</td>";
                echo "<td>" . $fila['apellido_materno'] . "</td>";
                echo "<td>" . $fila['ci'] . "</td>";
                echo "<td>" . $fila['rude'] . "</td>";
                echo "<td>" . $fila['direccion'] . "</td>";
                echo "<td>" . $fila['fecha_de_nacimiento'] . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
        <br>
        <input type="submit" name="eliminar" value="Eliminar Seleccionados" onclick="return confirm('¿Está seguro de eliminar estos estudiantes? Esta acción no se puede deshacer.');">
    </form>
</body>
</html>