<?php

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';

requerirRol('gerente');

$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Gerente</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <main class="dashboard-layout">
        <section class="card dashboard-card">
            <span class="role-chip">Gerente</span>
            <h1>Dashboard gerencial</h1>
            <p>Bienvenido, <?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?>.</p>
            <p class="muted">Aquí puedes revisar el estado comercial del sistema y dar seguimiento a decisiones operativas.</p>
            <ul>
                <li>Monitoreo de resultados de ventas.</li>
                <li>Seguimiento de inventario crítico.</li>
                <li>Supervisión del desempeño general.</li>
            </ul>
            <div class="toolbar">
                <a class="btn btn-secondary" href="index.php">Ver página principal</a>
                <a class="btn" href="logout.php">Cerrar sesión</a>
            </div>
        </section>
    </main>
</body>
</html>
