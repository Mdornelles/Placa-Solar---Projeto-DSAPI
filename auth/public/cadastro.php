<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: http://localhost:5500');
header('Vary: Origin');

function responder($sucesso, $mensagem, $status = 200)
{
    http_response_code($status);

    echo json_encode([
        'sucesso' => $sucesso,
        'mensagem' => $mensagem
    ]);

    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(false, 'Método não permitido.', 405);
}

$nome = trim($_POST['nome'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$senha = $_POST['senha'] ?? '';
$confirmarSenha = $_POST['confirmar_senha'] ?? '';

if ($nome === '' || mb_strlen($nome) > 100) {
    responder(false, 'Informe um nome válido.', 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
    responder(false, 'Informe um e-mail válido.', 400);
}

if (strlen($senha) < 6 || strlen($senha) > 72) {
    responder(false, 'A senha deve ter entre 6 e 72 bytes.', 400);
}

if ($senha !== $confirmarSenha) {
    responder(false, 'As senhas não coincidem.', 400);
}

try {
    require __DIR__ . '/../config/database.php';

    $consulta = $pdo->prepare(
        'SELECT id FROM usuarios WHERE email = ?'
    );

    $consulta->execute([$email]);

    if ($consulta->fetch()) {
        responder(false, 'Este e-mail já está cadastrado.', 409);
    }

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $cadastro = $pdo->prepare(
        'INSERT INTO usuarios (nome, email, senha)
         VALUES (?, ?, ?)'
    );

    $cadastro->execute([
        $nome,
        $email,
        $senhaHash
    ]);

    responder(true, 'Conta criada com sucesso!', 201);

} catch (PDOException $e) {

    if ($e->getCode() === '23000') {
        responder(false, 'Este e-mail já está cadastrado.', 409);
    }

    error_log($e->getMessage());

    responder(false, 'Erro interno ao realizar cadastro.', 500);
}