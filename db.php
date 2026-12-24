<?php
try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/ruleta.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE TABLE IF NOT EXISTS opciones (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nombre TEXT NOT NULL,
        eliminado INTEGER NOT NULL DEFAULT 0
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS historial (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        ganador TEXT NOT NULL,
        fecha TEXT NOT NULL
    )");

    $count = $pdo->query("SELECT COUNT(*) FROM opciones")->fetchColumn();
    if ($count == 0) {
        $ejemplos = ['Pizza', 'Tacos', 'Hamburguesa', 'Sushi', 'Pupusas'];
        $stmt = $pdo->prepare("INSERT INTO opciones (nombre) VALUES (?)");
        foreach ($ejemplos as $ej) {
            $stmt->execute([$ej]);
        }
    }
} catch (PDOException $e) {
    die("Error de base de datos: " . $e->getMessage());
}
?>
