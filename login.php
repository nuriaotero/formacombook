<?php
require_once 'includes/config.php';   // session_start() aquí
require_once 'includes/conexion.php';

$conn = conectarDB();

/* ===============================
   PROCESAR LOGIN
=============================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Buscar usuario por email
    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($usuario = $resultado->fetch_assoc()) {
        // Usuario encontrado, verificar contraseña
        if (password_verify($password, $usuario['password'])) {
            // ✅ Login correcto
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];

            header("Location: subir_foto.php");
            exit;
        } else {
            // ❌ Contraseña incorrecta
            $_SESSION['login_error'] = "Contraseña incorrecta";
        }
    } else {
        // ❌ Email no encontrado
        $_SESSION['login_error'] = "Email no encontrado";
    }

    // Redirige para limpiar POST y mostrar mensaje
    header("Location: subir_foto.php");
    exit;
}

/* ===============================
   MOSTRAR ERROR UNA VEZ
=============================== */
$error = '';
if (isset($_SESSION['login_error'])) {
    $error = $_SESSION['login_error'];
    unset($_SESSION['login_error']); // eliminar mensaje tras mostrarlo
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="auth-body">

<form class="auth-form" method="post">
    <h2>Iniciar sesión</h2>

    <?php if ($error): ?>
        <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <label for="email">Email</label>
    <input class="input" type="email" name="email" id="email" required>

    <label for="password">Contraseña</label>
    <input class="input" type="password" name="password" id="password" required>

    <button class="btn full" type="submit">Entrar</button>

    <a class="link" href="registro.php">Crear cuenta</a>
</form>

</body>
</html>
