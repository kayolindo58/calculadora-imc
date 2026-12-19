<?php
// Credenciais vindas de variaveis de ambiente (Railway/Render/etc.)
// ou do arquivo config.php (nao vai para o git; ver config.example.php).
$config = [];
if (is_file(__DIR__ . '/config.php')) {
    $config = require __DIR__ . '/config.php';
}

$servername = getenv('DB_HOST') ?: ($config['DB_HOST'] ?? 'localhost');
$port       = getenv('DB_PORT') ?: ($config['DB_PORT'] ?? '3306');
$username   = getenv('DB_USER') ?: ($config['DB_USER'] ?? 'root');
$password   = getenv('DB_PASS') ?: ($config['DB_PASS'] ?? '');
$dbname     = getenv('DB_NAME') ?: ($config['DB_NAME'] ?? 'pdoimc');

try {
    $pdo = new PDO(
        "mysql:host=$servername;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    die("Erro de conexao com o banco de dados. Verifique a configuracao (DB_HOST, DB_USER, DB_PASS, DB_NAME).");
}
