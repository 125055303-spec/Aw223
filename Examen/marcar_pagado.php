<?php

// Incluimos el archivo que contiene la conexión con la base de datos
require_once "conexion.php";

// Obtenemos el ID del gasto enviado mediante el formulario
// Lo convertimos a un número entero y, si no se recibe, asignamos 0
$id = (int) ($_POST['id'] ?? 0);

// Preparamos la consulta SQL para actualizar el estado del gasto
// Cambiamos el valor de pagado a 1 únicamente en el registro que tenga el ID indicado
$stmt = $conexion->prepare("UPDATE gastos SET pagado = 1 WHERE id = ?");

// Asociamos el ID del gasto con el parámetro de la consulta
// La letra "i" indica que el dato es de tipo entero
$stmt->bind_param("i", $id);

// Ejecutamos la consulta para actualizar el gasto en la base de datos
$stmt->execute();

// Regresamos a index.php para mostrar nuevamente la lista de gastos con su estado actualizado
header("Location: index.php");

// Finalizamos la ejecución del archivo
exit; 