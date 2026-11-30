<?php
// Incluimos el archivo que contiene las funciones para consultar los gastos
require_once "consulta.php";

// Consultamos todos los gastos registrados en la base de datos para actualizar
// la información que se muestra en la tabla, incluyendo los nuevos gastos agregados
$gastos  = consultaGastos();

// Obtenemos el resumen con el total gastado y los gastos pendientes
$resumen = resumenGastos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <!-- Configuramos la página para que se adapte al tamaño de la pantalla -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Título que aparece en la pestaña del navegador -->
    <title>Control de gastos personales</title>

    <!-- Conectamos la hoja de estilos CSS del proyecto -->
    <link rel="stylesheet" href="./CSS/estilos.css">

    <!-- Importamos Bootstrap Icons para utilizar iconos en la página -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<!-- Encabezado principal de la página -->
<header>
    <h1>Control de gastos personales</h1>

    <!-- Mostramos el resumen de los gastos registrados -->
    <div class="resumen">

        <!-- number_format() muestra el total con dos decimales -->
        <p>Total gastado: <strong>$<?= number_format($resumen['total'], 2) ?></strong></p>

        <!-- Convertimos el número de gastos pendientes a entero -->
        <p>Gastos pendientes: <strong><?= (int) $resumen['pendientes'] ?></strong></p>
    </div>

    <!-- Verificamos si se recibió un mensaje de estado mediante la URL -->
    <?php if (($_GET['estado'] ?? '') === 'exito'): ?>

        <!-- Mostramos un mensaje cuando el gasto se registró correctamente -->
        <p class="aviso exito">Gasto registrado correctamente.</p>

    <?php elseif (($_GET['estado'] ?? '') === 'error'): ?>

        <!-- Mostramos un mensaje cuando ocurrió un error al registrar el gasto -->
        <p class="aviso error">No se pudo registrar el gasto.</p>
    <?php endif; ?>

    <h2>Registrar nuevo gasto</h2>

    <!-- Formulario para registrar un gasto y enviar los datos mediante POST -->
    <form action="guardar_mensaje.php" method="POST">

        <!-- Campo para escribir el concepto o nombre del gasto -->
        <label for="concepto">Concepto:</label>
        <input type="text" id="concepto" name="concepto" required>

        <!-- Lista desplegable para seleccionar la categoría del gasto -->
        <label for="categoria">Categoría:</label>
        <select id="categoria" name="categoria" required>
            <option value="">Seleccione una categoría</option>
            <option value="Comida">Comida</option>
            <option value="Transporte">Transporte</option>
            <option value="Otros">Otros</option>
        </select>

        <!-- Campo para ingresar el monto del gasto -->
        <!-- step permite ingresar cantidades con decimales y min establece el mínimo permitido -->
        <label for="monto">Monto:</label>
        <input type="number" id="monto" name="monto" step="0.01" min="0.01" required>

        <!-- Botón que envía la información para guardar el gasto -->
        <button type="submit">Registrar gasto</button>
    </form>
</header>

<!-- Contenido principal donde se muestra el listado de gastos -->
<main>
    <section>
        <h2>Listado de gastos</h2>

        <!-- Tabla para organizar la información de los gastos registrados -->
        <table>
            <thead>
                <!-- Encabezados de las columnas de la tabla -->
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
            <!-- Recorremos los resultados de la consulta mientras existan registros -->
            <?php while ($g = $gastos->fetch_assoc()): ?>
                <tr>
                    <!-- Mostramos el concepto y utilizamos htmlspecialchars() para evitar interpretar código HTML -->
                    <td><?= htmlspecialchars($g['concepto']) ?></td>

                    <!-- Mostramos la categoría del gasto -->
                    <td><?= htmlspecialchars($g['categoria']) ?></td>

                    <!-- Mostramos el monto con dos decimales -->
                    <td>$<?= number_format($g['monto'], 2) ?></td>

                    <!-- Mostramos la fecha en la que se registró el gasto -->
                    <td><?= htmlspecialchars($g['fecha']) ?></td>

                    <td>
                        <!-- Asignamos una clase diferente dependiendo de si el gasto está pagado o pendiente -->
                        <span class="estado <?= $g['pagado'] ? 'pagado' : 'pendiente' ?>">

                            <!-- Mostramos el estado correspondiente del gasto -->
                            <?= $g['pagado'] ? 'Pagado' : 'Pendiente' ?>
                        </span>
                    </td>

                    <td>
                        <!-- Verificamos si el gasto todavía no ha sido pagado -->
                        <?php if (!$g['pagado']): ?>

                            <!-- Formulario para cambiar el estado del gasto a pagado -->
                            <form action="marcar_pagado.php" method="POST">

                                <!-- Enviamos el ID del gasto de forma oculta para identificar qué registro actualizar -->
                                <input type="hidden" name="id" value="<?= (int) $g['id'] ?>">

                                <!-- Botón para marcar el gasto como pagado -->
                                <button type="submit" class="btn-pagar">

                                    <!-- Icono de confirmación de Bootstrap Icons -->
                                    <i class="bi bi-check-circle"></i> Marcar pagado
                                </button>
                            </form>

                        <?php else: ?>

                            <!-- Si el gasto ya está pagado, mostramos un icono de confirmación -->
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