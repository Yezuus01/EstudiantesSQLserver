<?php
session_start();

$serverName = "(local)\SQLEXPRESS";
$database = "udesdb";
$error = "";

try {
    $conn = new PDO("sqlsrv:server=$serverName;Database=$database", "", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_GET['logout'])) {
        session_destroy();
        header("Location: login.php");
        exit;
    }

    if (isset($_POST['acceder'])) {
        $nombre_usuario = $_POST['nombre_usuario'];
        $contraseña = $_POST['contraseña'];

        if (empty($nombre_usuario) || empty($contraseña)) {
            $error = "Por favor, complete todos los campos.";
        } else {
            // Filtramos por 'estudiante' para coincidir con tu nuevo sistema
            $stmt = $conn->prepare("SELECT id_usuario, nombre_usuario, contraseña, tipo_usuario 
                                    FROM usuario 
                                    WHERE nombre_usuario = ? 
                                    AND tipo_usuario = 'estudiante'");
            
            $stmt->execute([$nombre_usuario]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && ($contraseña === $usuario['contraseña'])) {
                $_SESSION['usuario_id'] = $usuario['id_usuario'];
                $_SESSION['nombre_usuario'] = $usuario['nombre_usuario'];
                $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];

                header("Location: index.php");
                exit;
            } else {
                $error = "Acceso denegado: Usuario o contraseña incorrectos.";
            }
        }
    }
} catch (PDOException $e) {
    $error = "Error de conexión: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso al Portal Académico</title>
    <link rel="stylesheet" href="misestilos.css">
</head>
<body>
    <div class="contenedor_login">
        <h1>Portal Académico</h1>
        <?php if($error): ?>
            <div class="error" style="color:red; font-weight:bold; text-align:center; margin-bottom:15px;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="login.php" class="formulario">
            <input type="hidden" name="acceder" value="1">
            <label>Usuario:</label>
            <input type="text" name="nombre_usuario" required autofocus>
            <label>Contraseña:</label>
            <input type="password" name="contraseña" required>
            <button type="submit" class="boton_acceder">Entrar al Sistema</button>
        </form>
    </div>
</body>
</html>