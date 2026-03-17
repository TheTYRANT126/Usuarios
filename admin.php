<?php

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';

requerirRol('admin');

$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <main class="dashboard-layout">
        <section class="card dashboard-card">
            <span class="role-chip">Admin</span>
            <h1>Dashboard de administración</h1>
            <p>Bienvenido, <?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?>.</p>
            <p class="muted">Desde este perfil puedes administrar usuarios, revisar inventario y supervisar las ventas del sistema.</p>
            <ul>
                <li>Gestión general de accesorios y componentes.</li>
                <li>Control de usuarios y permisos.</li>
                <li>Consulta global de operaciones.</li>
            </ul>
            <div class="toolbar">
                <a class="btn btn-secondary" href="index.php">Ver página principal</a>
                <a class="btn" href="logout.php">Cerrar sesión</a>
            </div>
        </section>
    </main>
</body>
</html>
