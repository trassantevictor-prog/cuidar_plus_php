<?php
// config/database.php — le as credenciais das variaveis de ambiente (Render).
// NUNCA escreva senha aqui. No painel do Render: Environment > Environment Variables.

function db_connect(): PDO {
    $host = getenv('DB_HOST') ?: '';
    $port = getenv('DB_PORT') ?: '4000'; // porta padrao do TiDB
    $name = getenv('DB_NAME') ?: '';
    $user = getenv('DB_USER') ?: '';
    $pass = getenv('DB_PASS') ?: '';

    if ($host === '' || $name === '' || $user === '') {
        http_response_code(500);
        exit(json_encode(['ok' => false, 'erro' => 'Banco de dados nao configurado.']));
    }

    $dsn = "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4";
    try {
        return new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_SSL_CA => '/etc/ssl/certs/ca-certificates.crt',
        ]);
    } catch (PDOException $e) {
        error_log('Erro DB: ' . $e->getMessage()); // detalhe fica so no log, nunca na resposta
        http_response_code(500);
        exit(json_encode(['ok' => false, 'erro' => 'Falha ao conectar ao banco.']));
    }
}
