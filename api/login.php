<?php
// api/login.php — autenticacao real contra o TiDB
session_start();
require __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    exit(json_encode(['ok' => false, 'erro' => 'Metodo nao permitido.']));
}

$entrada = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$email = trim((string)($entrada['email'] ?? ''));
$senha = (string)($entrada['password'] ?? '');

if ($email === '' || $senha === '') {
    http_response_code(422);
    exit(json_encode(['ok' => false, 'erro' => 'Preencha e-mail e senha.']));
}

$pdo = db_connect();
$stmt = $pdo->prepare('SELECT id, nome, senha_hash, tipo FROM usuarios WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$usuario = $stmt->fetch();

if (!$usuario || !password_verify($senha, $usuario['senha_hash'])) {
    http_response_code(401);
    exit(json_encode(['ok' => false, 'erro' => 'E-mail ou senha invalidos.']));
}

session_regenerate_id(true);
$_SESSION['usuario_id']   = (int) $usuario['id'];
$_SESSION['usuario_nome'] = $usuario['nome'];
$_SESSION['usuario_tipo'] = $usuario['tipo'];

echo json_encode(['ok' => true, 'nome' => $usuario['nome']]);
