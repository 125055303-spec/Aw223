<?php

// Creamos la conexión con la base de datos utilizando MySQLi
// Parámetros: servidor, usuario, contraseña y nombre de la base de datos
$conexion = new mysqli("localhost", "root", "", "gastos_db");

// Verificamos si ocurrió algún error al intentar conectar con la base de datos
if ($conexion->connect_error) {
    // Si la conexión falla, detenemos la ejecución y mostramos el mensaje de error
    die("Conexion fallida: " . $conexion->connect_error);
}

// Establecemos la codificación UTF-8 para permitir caracteres especiales, acentos y ñ
$conexion->set_charset("utf8mb4");