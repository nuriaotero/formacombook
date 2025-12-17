<?php
$titulo = "Inicio - Formacombook";
require_once 'includes/header.php';
require_once 'includes/conexion.php';

$conn = conectarDB();

/* =========================
   PROCESAR VOTO
========================= */
if (isset($_GET['votar']) && isset($_SESSION['usuario_id'])) {
    $foto_id = intval($_GET['votar']);
    $usuario_id = $_SESSION['usuario_id'];

    // Comprobar que no es su propia foto
    $sql = "SELECT usuario_id FROM fotos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $foto_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $foto = $res->fetch_assoc();

    if ($foto && $foto['usuario_id'] != $usuario_id) {
        // Comprobar si ya votó
        $sql2 = "SELECT id FROM votos WHERE usuario_id = ? AND foto_id = ?";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->bind_param("ii", $usuario_id, $foto_id);
        $stmt2->execute();
        $res2 = $stmt2->get_result();

        if ($res2->num_rows === 0) {
            // Insertar voto
            $sql3 = "INSERT INTO votos (usuario_id, foto_id) VALUES (?, ?)";
            $stmt3 = $conn->prepare($sql3);
            $stmt3->bind_param("ii", $usuario_id, $foto_id);
            $stmt3->execute();
        }
    }

    header("Location: index.php");
    exit;
}

/* =========================
   LISTAR TODAS LAS FOTOS
========================= */
$sql = "
SELECT fotos.*, usuarios.nombre AS usuario,
       IFNULL((SELECT COUNT(*) FROM votos WHERE votos.foto_id = fotos.id),0) AS total_votos
FROM fotos
JOIN usuarios ON fotos.usuario_id = usuarios.id
WHERE borrada = 0
ORDER BY fecha_subida DESC
";
$stmt = $conn->prepare($sql);
$stmt->execute();
$fotos = $stmt->get_result();
?>

<h2>Todas las fotos</h2>
<div class="galeria">
<?php if ($fotos->num_rows === 0): ?>
    <p>No hay fotos subidas todavía.</p>
<?php endif; ?>

<?php while ($foto = $fotos->fetch_assoc()): ?>
    <div class="card">
        <img class="card-img" src="<?= htmlspecialchars($foto['ruta']) ?>" alt="Foto">
        <div class="card-body">
            <?php if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] != $foto['usuario_id']): ?>
                <a class="btn-like" href="index.php?votar=<?= $foto['id'] ?>">❤️ <?= $foto['total_votos'] ?></a>
            <?php else: ?>
                <span class="votos">❤️ <?= $foto['total_votos'] ?></span>
            <?php endif; ?>

            <span class="usuario"><?= htmlspecialchars($foto['usuario']) ?></span>
        </div>
    </div>
<?php endwhile; ?>
</div>

<?php
require_once 'includes/footer.php';
?>
