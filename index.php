<?php

declare(strict_types=1);

$rutaLogo = __DIR__ . '/logo.png';
$logoExiste = file_exists($rutaLogo);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda el Perrito</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <main class="home-layout">
        <section class="card home-card">
            <div class="logo-box">
                <?php if ($logoExiste): ?>
                    <img src="logo.png" alt="Logo de Tienda el Perrito">
                <?php else: ?>
                    <div class="logo-placeholder">Coloca aquí tu archivo <strong>logo.png</strong></div>
                <?php endif; ?>
            </div>
            <h1>Tienda el Perrito</h1>
            <a class="btn" href="login.php">Acceder</a>
        </section>
    </main>
</body>
</html>
