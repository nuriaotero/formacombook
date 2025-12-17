<?php
$titulo = "Registro - Formacombook";
require_once 'includes/header.php';
require_once 'includes/conexion.php';

$conn = conectarDB();
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validaciones básicas
    if (empty($nombre) || empty($email) || empty($password)) {
        $mensaje = "Todos los campos son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "Email inválido.";
    } else {
        // Comprobar si el email ya existe
        $sql = "SELECT id FROM usuarios WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $mensaje = "El email ya está registrado.";
        } else {
            // Insertar usuario
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $nombre, $email, $hash);
            $stmt->execute();

            // Loguear automáticamente
            session_start();
            $_SESSION['usuario_id'] = $stmt->insert_id;
            $_SESSION['usuario_nombre'] = $nombre;

            // Redirigir directamente a subir_foto.php
            header("Location: subir_foto.php");
            exit;
        }
    }
}
?>

<h2>Registro</h2>

<?php if ($mensaje): ?>
    <div class="error"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<form class="auth-form" method="post">
    <label for="nombre">Nombre</label>
    <input class="input" type="text" name="nombre" id="nombre" required>

    <label for="email">Email</label>
    <input class="input" type="email" name="email" id="email" required>

    <label for="password">Contraseña</label>
    <input class="input" type="password" name="password" id="password" required>

    <button class="btn full" type="submit">Registrarse</button>
    <a class="link" href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
</form>

<?php
require_once 'includes/footer.php';
?>
