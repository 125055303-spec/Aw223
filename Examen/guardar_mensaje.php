<?php
require_once "conexion.php";

$concepto  = trim($_POST['concepto'] ?? '');
$categoria = $_POST['categoria'] ?? '';
$monto     = (float) ($_POST['monto'] ?? 0);

$sql  = "INSERT INTO gastos (concepto, monto, categoria) VALUES (?, ?, ?)";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("sds", $concepto, $monto, $categoria);

if ($stmt->execute()) {
    header("Location: index.php?estado=exito");
} else {
    header("Location: index.php?estado=error");
}
exit;