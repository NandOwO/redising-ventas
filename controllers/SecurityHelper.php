<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function asegurarTokenCsrf(): string
{
    if (empty($_SESSION['token_csrf'])) {
        $_SESSION['token_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['token_csrf'];
}

function exigirSesionJson(): void
{
    if (empty($_SESSION['usuario'])) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['exito' => false, 'mensaje' => 'Sesion no valida']);
        exit;
    }
}

function exigirPostConCsrf(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        http_response_code(405);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['exito' => false, 'mensaje' => 'Metodo no permitido']);
        exit;
    }

    $tokenCabecera = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $tokenCuerpo = $_POST['_csrf'] ?? '';
    $tokenRecibido = $tokenCabecera !== '' ? $tokenCabecera : $tokenCuerpo;

    if ($tokenRecibido === '' || !hash_equals(asegurarTokenCsrf(), $tokenRecibido)) {
        http_response_code(419);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['exito' => false, 'mensaje' => 'Token CSRF invalido']);
        exit;
    }
}

