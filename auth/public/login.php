<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: http://localhost:5500');
header('Access-Control-Allow-Credentials: true');
header('Vary: Origin');
header('Cache-Control: no-store');

function responder($sucesso, $mensagem, $status = 200) {
    http_response_code($status);
    echo json_encode(['sucesso' => $sucesso, 'mensagem' => $mensagem], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(false, 'Método não permitido.', 405);
}
if (isset($_SERVER['HTTP_ORIGIN']) && $_SERVER['HTTP_ORIGIN'] !== 'http://localhost:5500') {
    responder(false, 'Origem não permitida.', 403);
}
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';
if (!is_string($email) || !is_string($senha)) {
    responder(false, 'Dados inválidos.', 400);
}
$email = strtolower(trim($email));
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255 || $senha === '' || strlen($senha) > 72) {
    responder(false, 'E-mail ou senha inválidos.', 401);
}
try {
    require __DIR__ . '/../config/database.php';
    $consulta = $pdo->prepare('SELECT id, nome, email, senha FROM usuarios WHERE email = ? LIMIT 1');
    $consulta->execute([$email]);
    $usuario = $consulta->fetch();
    if (!$usuario || !password_verify($senha, $usuario['senha'])) {
        responder(false, 'E-mail ou senha inválidos.', 401);
    }
    ini_set('session.use_strict_mode', '1');
    session_name('ELEKEEPER_SESSION');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'secure' => false, 'samesite' => 'Lax']);
    if (!session_start() || !session_regenerate_id(true)) {
        responder(false, 'Não foi possível iniciar a sessão.', 500);
    }
    $_SESSION = ['usuario_id' => (int) $usuario['id'], 'nome' => $usuario['nome'], 'email' => $usuario['email']];
    session_write_close();
    responder(true, 'Login realizado com sucesso!');
} catch (Throwable $e) {
    error_log($e->getMessage());
    responder(false, 'Erro interno ao realizar login.', 500);
}
