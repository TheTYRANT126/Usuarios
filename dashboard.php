<?php

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';

requerirLogin();

$rol = $_SESSION['usuario']['rol'];

if ($rol === 'admin') {
    header('Location: admin.php');
    exit;
}

if ($rol === 'cajero') {
    header('Location: cajero.php');
    exit;
}

header('Location: gerente.php');
exit;
