<?php
require_once "conexion.php";

// Todos los gastos, el más reciente primero
function consultaGastos() {
    global $conexion;
    return $conexion->query("SELECT * FROM gastos ORDER BY id DESC");
}

// Total gastado (solo lo ya pagado) y número de pendientes
function resumenGastos() {
    global $conexion;
    $sql = "SELECT
                COALESCE(SUM(CASE WHEN pagado = 1 THEN monto END), 0) AS total,
                COALESCE(SUM(pagado = 0), 0) AS pendientes
            FROM gastos";
    return $conexion->query($sql)->fetch_assoc();
}