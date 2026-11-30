<?php

// Incluimos el archivo que contiene la conexión con la base de datos
require_once "conexion.php";

// Obtenemos el concepto enviado mediante el formulario
// trim() elimina los espacios al inicio y al final
// Si no se recibe ningún dato, asignamos una cadena vacía
$concepto  = trim($_POST['concepto'] ?? '');

// Obtenemos la categoría seleccionada en el formulario
// Si no se recibe ningún valor, asignamos una cadena vacía
$categoria = $_POST['categoria'] ?? '';

// Obtenemos el monto ingresado y lo convertimos a un número decimal
// Si no se recibe ningún dato, asignamos el valor 0
$monto     = (float) ($_POST['monto'] ?? 0);

// Preparamos la consulta SQL para insertar un nuevo gasto
// Los signos de interrogación representan los valores que se enviarán después
$sql  = "INSERT INTO gastos (concepto, monto, categoria) VALUES (?, ?, ?)";

// Preparamos la consulta utilizando la conexión con la base de datos
$stmt = $conexion->prepare($sql);

// Asociamos los valores con los parámetros de la consulta
// "sds" indica el tipo de dato: string, double y string
$stmt->bind_param("sds", $concepto, $monto, $categoria);

// Ejecutamos la consulta para guardar el nuevo gasto
if ($stmt->execute()) {
    // Si se guarda correctamente, regresamos a index.php indicando que fue exitoso
    header("Location: index.php?estado=exito");
} else {
    // Si ocurre algún error, regresamos indicando que el registro falló
    header("Location: index.php?estado=error");
}

// Finalizamos la ejecución del archivo
exit;