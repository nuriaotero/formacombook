<?php
function estaLogueado() {
    return isset($_SESSION['usuario_id']);
}

function redirigirSiNoLogueado() {
    if (!estaLogueado()) {
        header("Location: login.php");
        exit;
    }
}
