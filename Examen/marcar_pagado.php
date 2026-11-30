<?php
require_once "conexion.php";

$id = (int) ($_POST['id'] ?? 0);

$stmt = $conexion->prepare("UPDATE gastos SET pagado = 1 WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php");
exit;