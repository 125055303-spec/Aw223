<?php

// Incluimos el archivo donde se encuentra la conexión con la base de datos
require_once "conexion.php";

// Función para consultar todos los gastos registrados
function consultaGastos() {
    // Indicamos que utilizaremos la variable de conexión creada fuera de la función
    global $conexion;

    // Consultamos todos los registros de la tabla gastos
    // ORDER BY id DESC muestra primero los gastos más recientes
    return $conexion->query("SELECT * FROM gastos ORDER BY id DESC");
}

// Función para obtener un resumen de los gastos registrados
// Calcula el total de los gastos pagados y cuenta los que siguen pendientes
function resumenGastos() {
    // Utilizamos la conexión global con la base de datos
    global $conexion;

    // Consulta SQL para calcular el total gastado y el número de gastos pendientes
    $sql = "SELECT
                // Sumamos únicamente los montos de los gastos que ya fueron pagados
                COALESCE(SUM(CASE WHEN pagado = 1 THEN monto END), 0) AS total,

                // Contamos los gastos que todavía no han sido pagados
                COALESCE(SUM(pagado = 0), 0) AS pendientes
            FROM gastos";

    // Ejecutamos la consulta y obtenemos los resultados como un arreglo asociativo
    return $conexion->query($sql)->fetch_assoc();
}