<?php

declare(strict_types=1);

$host = '127.0.0.1';
$database = 'tienda_computo';
$username = 'root';
$password = '';

$conexion = mysqli_connect($host, $username, $password, $database);

if ($conexion === false) {
    die('No fue posible conectar con la base de datos.');
}

mysqli_set_charset($conexion, 'utf8mb4');
