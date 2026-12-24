<?php
require 'db.php';

$activas = $pdo->query("SELECT * FROM opciones WHERE eliminado = 0 ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
$descartadas = $pdo->query("SELECT * FROM opciones WHERE eliminado = 1 ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
$historial = $pdo->query("SELECT * FROM historial ORDER BY id DESC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);

$ganadorReciente = $_GET['ganador'] ?? null;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruleta de Decisiones</title>
    <title>Para Daniela</title>
    
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #111827;
            color: #f9fafb;
            margin: 0;
            padding: 20px;
        }
        .contenedor {
            max-width: 560px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            font-size: 1.6rem;
            margin-bottom: 16px;
        }
        .ruleta-box {
            position: relative;
            width: 280px;
            height: 280px;
            margin: 0 auto 20px auto;
        }
        canvas {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            box-shadow: 0 0 20px rgba(0,0,0,0.6);
            transition: transform 4s cubic-bezier(0.17, 0.67, 0.12, 0.99);
        }
        .puntero {
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 14px solid transparent;
            border-right: 14px solid transparent;
            border-top: 24px solid #ef4444;
            z-index: 10;
        }
        .panel {
            background: #1f2937;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 16px;
        }
        .btn-girar {
            width: 100%;
            padding: 14px;
            font-size: 18px;
            font-weight: bold;
            background: #10b981;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn-girar:disabled {
            background: #4b5563;
            cursor: not-allowed;
        }
        .check-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            font-size: 14px;
            color: #d1d5db;
        }
        .ganador-banner {
            background: #f59e0b;
            color: #111827;
            text-align: center;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1.2rem;
            margin-bottom: 16px;
        }
        .form-inline {
            display: flex;
            gap: 8px;
        }
        input[type="text"] {
            flex: 1;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #374151;
            background: #111827;
            color: white;
            font-size: 15px;
        }
        .btn-add {
            padding: 10px 16px;
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        .lista-opciones {
            list-style: none;
            padding: 0;
            margin: 12px 0 0 0;
        }
        .lista-opciones li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 10px;
            background: #111827;
            border-radius: 6px;
            margin-bottom: 6px;
            font-size: 14px;
        }
        .lista-opciones li.tachado {
            opacity: 0.5;
            text-decoration: line-through;
        }
        a.link-del {
            color: #f87171;
            text-decoration: none;
            font-weight: bold;
            padding: 2px 6px;
        }
        a.link-restaurar {
            color: #60a5fa;
            font-size: 13px;
            text-decoration: none;
        }
        .historial-item {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            padding: 6px 0;
            border-bottom: 1px solid #374151;
            color: #d1d5db;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h1>Ruleta de Decisiones</h1>

        <?php if ($ganadorReciente): ?>
            <div class="ganador-banner">Resultado: <?= htmlspecialchars($ganadorReciente) ?></div>
        <?php endif; ?>

        <div class="ruleta-box">
            <div class="puntero"></div>
            <canvas id="ruleta" width="300" height="300"></canvas>
        </div>

        <div class="panel">
            <form id="formGirar" action="acciones.php" method="POST">
                <input type="hidden" name="ganador_id" id="ganador_id">
                <button type="button" id="btnGirar" class="btn-girar" <?= count($activas) < 2 ? 'disabled' : '' ?>>
                    <?= count($activas) < 2 ? 'Agrega al menos 2 opciones' : '¡Girar Ruleta!' ?>
                </button>
                <label class="check-row">
                    <input type="checkbox" name="descartar" value="1" checked>
                    Descartar opción ganadora para la próxima ronda
                </label>
            </form>
        </div>

        <div class="panel">
            <form class="form-inline" action="acciones.php" method="POST">
                <input type="text" name="nombre" placeholder="Nueva opción (ej. Cine, Juan...)" required>
                <button type="submit" name="agregar" class="btn-add">Añadir</button>
            </form>

            <ul class="lista-opciones">
                <?php foreach ($activas as $op): ?>
                    <li>
                        <span><?= htmlspecialchars($op['nombre']) ?></span>
                        <a href="acciones.php?borrar=<?= $op['id'] ?>" class="link-del">✕</a>
                    </li>
                <?php endforeach; ?>

                <?php foreach ($descartadas as $op): ?>
                    <li class="tachado">
                        <span><?= htmlspecialchars($op['nombre']) ?></span>
                        <a href="acciones.php?borrar=<?= $op['id'] ?>" class="link-del">✕</a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php if (!empty($descartadas)): ?>
                <div style="margin-top: 10px; text-align: right;">
                    <a href="acciones.php?restaurar=1" class="link-restaurar">↺ Restaurar opciones descartadas</a>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($historial)): ?>
            <div class="panel">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                    <strong>Últimos resultados</strong>
                    <a href="acciones.php?limpiar_historial=1" class="link-restaurar">Limpiar</a>
                </div>
                <?php foreach ($historial as $h): ?>
                    <div class="historial-item">
                        <span><?= htmlspecialchars($h['ganador']) ?></span>
                        <span><?= htmlspecialchars($h['fecha']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        const opciones = <?= json_encode($activas) ?>;
        const canvas = document.getElementById('ruleta');
        const ctx = canvas.getContext('2d');
        const colores = ['#3b82f6', '#8b5cf6', '#ec4899', '#f59e0b', '#10b981', '#06b6d4', '#f43f5e', '#84cc16'];

        function dibujarRuleta() {
            const total = opciones.length;
            if (total === 0) return;
            const arco = (2 * Math.PI) / total;
            const radio = canvas.width / 2;

            ctx.clearRect(0, 0, canvas.width, canvas.height);

            opciones.forEach((op, i) => {
                const anguloInicio = i * arco - Math.PI / 2;
                const anguloFin = anguloInicio + arco;

                ctx.beginPath();
                ctx.fillStyle = colores[i % colores.length];
                ctx.moveTo(radio, radio);
                ctx.arc(radio, radio, radio, anguloInicio, anguloFin);
                ctx.fill();

                ctx.save();
                ctx.translate(radio, radio);
                ctx.rotate(anguloInicio + arco / 2);
                ctx.textAlign = "right";
                ctx.fillStyle = "#ffffff";
                ctx.font = "bold 14px sans-serif";
                const texto = op.nombre.length > 14 ? op.nombre.substring(0, 13) + '…' : op.nombre;
                ctx.fillText(texto, radio - 14, 5);
                ctx.restore();
            });
        }

        dibujarRuleta();

        document.getElementById('btnGirar').addEventListener('click', function() {
            if (opciones.length < 2) return;
            this.disabled = true;

            const total = opciones.length;
            const indiceGanador = Math.floor(Math.random() * total);
            const gradosPorSegmento = 360 / total;

            // Calcular ángulo para que el segmento ganador quede arriba en el puntero
            const anguloCentroGanador = indiceGanador * gradosPorSegmento + (gradosPorSegmento / 2);
            const vueltasExtra = 360 * 6;
            const rotacionFinal = vueltasExtra + (360 - anguloCentroGanador);

            canvas.style.transform = `rotate(${rotacionFinal}deg)`;

            setTimeout(() => {
                document.getElementById('ganador_id').value = opciones[indiceGanador].id;
                document.getElementById('formGirar').submit();
            }, 4200);
        });
    </script>
</body>
</html>
