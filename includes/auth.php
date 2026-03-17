<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function usuarioAutenticado(): bool
{
    return isset($_SESSION['usuario']);
}

function requerirLogin(): void
{
    if (!usuarioAutenticado()) {
        header('Location: login.php');
        exit;
    }
}

function requerirRol(string $rol): void
{
    requerirLogin();

    if (($_SESSION['usuario']['rol'] ?? '') !== $rol) {
        header('Location: dashboard.php');
        exit;
    }
}
