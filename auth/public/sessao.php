<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

ini_set('session.use_strict_mode', '1');
session_name('ELEKEEPER_SESSION');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'secure' => false,
    'samesite' => 'Lax'
]);

if (!isset($_COOKIE[session_name()])) {
    http_response_code(401);
    echo json_encode(['autenticado' => false]);
    exit;
}

if (!session_start(['read_and_close' => true])) {
    http_response_code(500);
    echo json_encode(['autenticado' => false]);
    exit;
}

if (empty($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['autenticado' => false]);
    exit;
}

echo json_encode(['autenticado' => true]);