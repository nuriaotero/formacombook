<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= isset($titulo) ? $titulo : 'Formacombook' ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header class="header">
    <div class="container header-container">
        <h1 class="logo">📘 FORMACOMBOOK</a></h1>
        <nav class="nav">
            <?php if (isset($_SESSION['usuario_id'])): ?>
                 <a class="nav-link" href="index.php">Inicio</a>
                <a class="nav-link" href="subir_foto.php">Mi Dashboard</a>
                <a class="nav-link" href="logout.php">Cerrar sesión</a>
            <?php else: ?>
                <a class="nav-link" href="index.php">Inicio</a>
                <a class="nav-link" href="login.php">Login</a>
                <a class="nav-link" href="registro.php">Registro</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container">
