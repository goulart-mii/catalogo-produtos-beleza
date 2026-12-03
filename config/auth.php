<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function exigirAdministrador(): void
{
    if (empty($_SESSION['administrador_id'])) {
        header('Location: login.php');
        exit;
    }
}

function gerarTokenCSRF(): string
{
    if (empty($_SESSION['token_csrf'])) {
        $_SESSION['token_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['token_csrf'];
}

function validarTokenCSRF(): bool
{
    $token = $_POST['token_csrf'] ?? '';

    return is_string($token)
        && !empty($_SESSION['token_csrf'])
        && hash_equals($_SESSION['token_csrf'], $token);
}