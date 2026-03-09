<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }

$serverName = "(local)\SQLEXPRESS";
$database = "udesdb";

try {
    $conn = new PDO("sqlsrv:server=$serverName;Database=$database", "", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Contamos solo estudiantes
    $stmt = $conn->query("SELECT COUNT(*) as total FROM estudiantes");
    $totalEstudiantes = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

} catch (PDOException $e) {
    $totalEstudiantes = "Error";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Gestión Estudiantil</title>
    <link rel="stylesheet" href="misestilos.css">
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header"><h2>Menú Académico</h2></div>
        <nav>
            <ul class="sidebar-nav">
                <li><a href="index.php" class="active"><i class="fas fa-home"></i> Inicio</a></li>
                <li><a href="ListarEstudiantes.php"><i class="fas fa-list"></i> Ver Estudiantes</a></li>
                <li><a href="AgregarEstudiantes.php"><i class="fas fa-user-plus"></i> Nuevo Estudiante</a></li>
                <li><a href="ModificarEstudiantes.php"><i class="fas fa-edit"></i> Modificar</a></li>
                <li><a href="EliminarEstudiantes.php"><i class="fas fa-trash-alt"></i> Eliminar</a></li>
                <li><a href="login.php?logout=1" style="color: #ff9999;"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
            </ul>
        </nav>
    </aside>

    <main class="main-content">
        <div class="header">
            <h1><i class="fas fa-user-graduate"></i> Dashboard Académico</h1>
            <div class="header-info">
                <p>Estudiantes registrados: <strong><?php echo $totalEstudiantes; ?></strong></p>
            </div>
        </div>

        <h2 class="cards-title">Acciones Rápidas</h2>
        <div class="cards-container">
            <a href="ListarEstudiantes.php" class="card"><i class="fas fa-list"></i> <h3>Ver Lista</h3></a>
            <a href="AgregarEstudiantes.php" class="card"><i class="fas fa-user-plus"></i> <h3>Adicionar</h3></a>
            <a href="ModificarEstudiantes.php" class="card"><i class="fas fa-edit"></i> <h3>Modificar</h3></a>
            <a href="EliminarEstudiantes.php" class="card"><i class="fas fa-trash-alt"></i> <h3>Eliminar</h3></a>
        </div>
    </main>
</body>
</html>