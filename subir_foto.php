<?php
require_once 'includes/header.php';
require_once 'includes/conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$conn = conectarDB();
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto'])) {
    $usuario_id = $_SESSION['usuario_id'];
    $archivo = $_FILES['foto'];
    $nombre_archivo = $archivo['name'];
    $tipo = $archivo['type'];
    $tmp_name = $archivo['tmp_name'];
    $error = $archivo['error'];
    $tamanio = $archivo['size'];

    // Validar error de subida
    if ($error !== 0) {
        $mensaje = "Error al subir la imagen.";
    }
    // Validar tipo de archivo
    elseif (!in_array($tipo, ['image/jpeg','image/png','image/webp'])) {
        $mensaje = "Solo se permiten archivos JPG, PNG o WEBP.";
    }
    // Validar tamaño máximo de archivo (por ejemplo 5MB)
    elseif ($tamanio > 5 * 1024 * 1024) {
        $mensaje = "El archivo es demasiado grande. Máximo 5MB.";
    }
    else {
        // Validar dimensiones
        list($width, $height) = getimagesize($tmp_name);
        if ($width > 660 || $height > 600) {
            $mensaje = "La imagen supera las dimensiones máximas de 660x600 px.";
        } else {
            // Crear carpeta si no existe
            if (!is_dir('uploads/fotos')) {
                mkdir('uploads/fotos', 0777, true);
            }

            $ruta_destino = 'uploads/fotos/' . time() . '_' . basename($nombre_archivo);
            if (move_uploaded_file($tmp_name, $ruta_destino)) {
                // Insertar en DB
                $sql = "INSERT INTO fotos (usuario_id, ruta) VALUES (?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("is", $usuario_id, $ruta_destino);
                $stmt->execute();
                $mensaje = "Foto subida correctamente.";
            } else {
                $mensaje = "Error al guardar la imagen.";
            }
        }
    }
}

// Listar fotos del usuario
$sql = "SELECT *, IFNULL((SELECT COUNT(*) FROM votos WHERE votos.foto_id = fotos.id),0) AS total_votos FROM fotos WHERE usuario_id = ? AND borrada = 0 ORDER BY fecha_subida DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['usuario_id']);
$stmt->execute();
$fotos = $stmt->get_result();
?>

<h2>Subir Foto</h2>

<?php if ($mensaje): ?>
    <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="auth-form">
    <label for="foto">Selecciona una foto (Max 5MB): </label>
    <input class="input" type="file" name="foto" id="foto" required>
    <button class="btn full" type="submit">Subir Foto</button>
</form>

<h3>Mis Fotos</h3>
<div class="galeria">
    <?php while ($foto = $fotos->fetch_assoc()): ?>
        <div class="card">
            <img class="card-img" src="<?= htmlspecialchars($foto['ruta']) ?>" alt="Foto">
            <div class="card-body">
                <span class="votos">❤️ <?= $foto['total_votos'] ?></span>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php
require_once 'includes/footer.php';
?>
