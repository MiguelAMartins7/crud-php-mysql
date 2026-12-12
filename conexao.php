<?php
// Configuração local: defina as variáveis DB_* no ambiente quando necessário.
$servidor = getenv('DB_HOST') ?: '127.0.0.1';
$banco = getenv('DB_NAME') ?: 'dbteste';
$usuario = getenv('DB_USER') ?: 'root';
$senha = getenv('DB_PASSWORD');
$senha = $senha === false ? '' : $senha;
$porta = getenv('DB_PORT') ?: '3306';

try {
    $cmd = new PDO("mysql:host=$servidor;port=$porta;dbname=$banco;charset=utf8mb4", $usuario, $senha, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    error_log('Falha na conexão com o banco de dados.');
    http_response_code(500);
    exit('Não foi possível conectar ao banco. Verifique as configurações locais.');
}
