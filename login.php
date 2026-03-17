<?php

declare(strict_types=1);

require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/auth.php';

if (usuarioAutenticado()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $contrasena = trim($_POST['contrasena'] ?? '');

    $patron = '/^(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9])[A-Z].{7,}$/';

    if ($usuario === '' || $contrasena === '') {
        $error = 'Debes capturar usuario y contraseña.';
    } elseif (!preg_match($patron, $contrasena)) {
        $error = 'La contraseña debe iniciar con mayúscula, tener una minúscula, un número, un carácter especial y mínimo 8 caracteres.';
    } else {
        $consulta = mysqli_prepare(
            $conexion,
            'SELECT id, usuario, nombre, rol, password FROM usuarios WHERE usuario = ? LIMIT 1'
        );

        if ($consulta !== false) {
            mysqli_stmt_bind_param($consulta, 's', $usuario);
            mysqli_stmt_execute($consulta);
            $resultado = mysqli_stmt_get_result($consulta);
            $fila = mysqli_fetch_assoc($resultado);
            mysqli_stmt_close($consulta);

            if ($fila !== null && password_verify($contrasena, $fila['password'])) {
                $_SESSION['usuario'] = [
                    'id' => (int) $fila['id'],
                    'usuario' => $fila['usuario'],
                    'nombre' => $fila['nombre'],
                    'rol' => $fila['rol'],
                ];

                header('Location: dashboard.php');
                exit;
            }
        }

        $error = 'Usuario o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Tienda el Perrito</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <main class="auth-layout">
        <section class="card">
            <h1>Acceso al sistema</h1>
            <p class="muted">Venta de accesorios y componentes de computadoras.</p>

            <?php if ($error !== ''): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="field">
                    <label for="usuario">Usuario</label>
                    <input type="text" id="usuario" name="usuario" required>
                </div>

                <div class="field">
                    <label for="contrasena">Contraseña</label>
                    <input type="password" id="contrasena" name="contrasena" required>
                </div>

                <button class="btn" type="submit">Iniciar sesión</button>
            </form>
        </section>
    </main>
</body>
</html>
