<?php
require 'db.php';

// Agregar nueva opción (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar'])) {
    $nombre = trim($_POST['nombre']);
    if ($nombre !== '') {
        $stmt = $pdo->prepare("INSERT INTO opciones (nombre) VALUES (?)");
        $stmt->execute([$nombre]);
    }
}

// Registrar ganador desde la ruleta (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ganador_id'])) {
    $id = (int)$_POST['ganador_id'];
    $eliminar = isset($_POST['descartar']) ? 1 : 0;

    $stmt = $pdo->prepare("SELECT nombre FROM opciones WHERE id = ?");
    $stmt->execute([$id]);
    $opcion = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($opcion) {
        $ins = $pdo->prepare("INSERT INTO historial (ganador, fecha) VALUES (?, ?)");
        $ins->execute([$opcion['nombre'], date('H:i:s')]);

        if ($eliminar) {
            $upd = $pdo->prepare("UPDATE opciones SET eliminado = 1 WHERE id = ?");
            $upd->execute([$id]);
        }
    }
    header("Location: index.php?ganador=" . urlencode($opcion['nombre']));
    exit;
}

// Restaurar todas las opciones descartadas (GET)
if (isset($_GET['restaurar'])) {
    $pdo->exec("UPDATE opciones SET eliminado = 0");
}

// Borrar una opción definitivamente (GET)
if (isset($_GET['borrar'])) {
    $id = (int)$_GET['borrar'];
    $stmt = $pdo->prepare("DELETE FROM opciones WHERE id = ?");
    $stmt->execute([$id]);
}

// Limpiar historial (GET)
if (isset($_GET['limpiar_historial'])) {
    $pdo->exec("DELETE FROM historial");
}

header("Location: index.php");
exit;
?>
