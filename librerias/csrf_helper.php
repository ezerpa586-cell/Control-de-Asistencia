<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function generarTokenCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validarTokenCSRF($token) {
    return !empty($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

function campoCSRF() {
    return '<input type="hidden" name="csrf_token" value="' . generarTokenCSRF() . '">';
}
