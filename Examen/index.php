<?php
require_once "consulta.php";

$gastos  = consultaGastos();
$resumen = resumenGastos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de gastos personales</title>
    <link rel="stylesheet" href="./CSS/estilos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<header>
    <h1>Control de gastos personales</h1>

    <div class="resumen">
        <p>Total gastado: <strong>$<?= number_format($resumen['total'], 2) ?></strong></p>
        <p>Gastos pendientes: <strong><?= (int) $resumen['pendientes'] ?></strong></p>
    </div>

    <?php if (($_GET['estado'] ?? '') === 'exito'): ?>
        <p class="aviso exito">Gasto registrado correctamente.</p>
    <?php elseif (($_GET['estado'] ?? '') === 'error'): ?>
        <p class="aviso error">No se pudo registrar el gasto.</p>
    <?php endif; ?>

    <h2>Registrar nuevo gasto</h2>
    <form action="guardar_mensaje.php" method="POST">
        <label for="concepto">Concepto:</label>
        <input type="text" id="concepto" name="concepto" required>

        <label for="categoria">Categoría:</label>
        <select id="categoria" name="categoria" required>
            <option value="">Seleccione una categoría</option>
            <option value="Comida">Comida</option>
            <option value="Transporte">Transporte</option>
            <option value="Otros">Otros</option>
        </select>

        <label for="monto">Monto:</label>
        <input type="number" id="monto" name="monto" step="0.01" min="0.01" required>

        <button type="submit">Registrar gasto</button>
    </form>
</header>

<main>
    <section>
        <h2>Listado de gastos</h2>
        <table>
            <thead>
                <tr>
                    <th>Concepto</th>
                    <th>Categoría</th>
                    <th>Monto</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($g = $gastos->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($g['concepto']) ?></td>
                    <td><?= htmlspecialchars($g['categoria']) ?></td>
                    <td>$<?= number_format($g['monto'], 2) ?></td>
                    <td><?= htmlspecialchars($g['fecha']) ?></td>
                    <td>
                        <span class="estado <?= $g['pagado'] ? 'pagado' : 'pendiente' ?>">
                            <?= $g['pagado'] ? 'Pagado' : 'Pendiente' ?>
                        </span>
                    </td>
                    <td>
                        <?php if (!$g['pagado']): ?>
                            <form action="marcar_pagado.php" method="POST">
                                <input type="hidden" name="id" value="<?= (int) $g['id'] ?>">
                                <button type="submit" class="btn-pagar">
                                    <i class="bi bi-check-circle"></i> Marcar pagado
                                </button>
                            </form>
                        <?php else: ?>
                            <i class="bi bi-check-circle-fill ok"></i>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </section>
</main>

</body>
</html>