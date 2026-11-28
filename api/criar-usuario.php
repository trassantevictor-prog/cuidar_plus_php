<?php
// api/criar-usuario.php — cria novas contas de acesso no TiDB
session_start();
require __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_tipo'] ?? '') !== 'admin') {
    http_response_code(403);
    exit(json_encode(['ok' => false, 'erro' => 'Apenas administradores logados podem criar contas.']));
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    exit(json_encode(['ok' => false, 'erro' => 'Metodo nao permitido.']));
}

$entrada = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$nome  = trim((string)($entrada['nome'] ?? ''));
$email = trim((string)($entrada['email'] ?? ''));
$senha = (string)($entrada['password'] ?? '');
$tipo  = in_array($entrada['tipo'] ?? '', ['cuidadora', 'responsavel'], true) ? $entrada['tipo'] : 'cuidadora';

if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 6) {
    http_response_code(422);
    exit(json_encode(['ok' => false, 'erro' => 'Verifique nome, e-mail valido e senha de no minimo 6 caracteres.']));
}

$pdo = db_connect();

$stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    http_response_code(409);
    exit(json_encode(['ok' => false, 'erro' => 'Este e-mail ja possui conta. Faca login.']));
}

$stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash, tipo) VALUES (?, ?, ?, ?)');
$stmt->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT), $tipo]);

echo json_encode(['ok' => true, 'nome' => $nome]);
