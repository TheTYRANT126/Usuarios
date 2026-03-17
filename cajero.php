<?php

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';

requerirRol('cajero');

$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Cajero</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <main class="dashboard-layout">
        <section class="card dashboard-card">
            <span class="role-chip">Cajero</span>
            <h1>Dashboard de caja</h1>
            <p>Bienvenido, <?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?>.</p>
            <p class="muted">Este perfil está orientado al registro de ventas y consulta rápida de productos disponibles.</p>
            <ul>
                <li>Registro de ventas de componentes y periféricos.</li>
                <li>Consulta de existencias disponibles.</li>
                <li>Atención al cliente en punto de venta.</li>
            </ul>
            <div class="toolbar">
                <a class="btn btn-secondary" href="index.php">Ver página principal</a>
                <a class="btn" href="logout.php">Cerrar sesión</a>
            </div>
        </section>
    </main>
</body>
</html>
