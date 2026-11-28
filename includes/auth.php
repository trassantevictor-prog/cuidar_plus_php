<?php
// includes/auth.php — guarda de autenticacao do Cuidar+
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function esta_logado(): bool {
    return isset($_SESSION['usuario_id']);
}

function eh_admin(): bool {
    return ($_SESSION['usuario_tipo'] ?? '') === 'admin';
}

function exigir_login(): void {
    if (!esta_logado()) {
        header('Location: checklist-cuidadora.php');
        exit;
    }
}

function exigir_admin(): void {
    exigir_login();
    if (!eh_admin()) {
        header('Location: index.php');
        exit;
    }
}
