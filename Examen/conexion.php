<?php
$conexion = new mysqli("localhost", "root", "", "gastos_db");
if ($conexion->connect_error) {
    die("Conexion fallida: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");