<?php
declare(strict_types=1);

/** Conexão PDO do Velary. Use database.local.php ou variáveis de ambiente. */
function velaryPdo(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $localFile = __DIR__ . '/database.local.php';
    $local = is_file($localFile) ? require $localFile : [];
    if (!is_array($local)) {
        $local = [];
    }

    $host = (string) ($local['host'] ?? getenv('VELARY_DB_HOST') ?: '127.0.0.1');
    $port = (int) ($local['port'] ?? getenv('VELARY_DB_PORT') ?: 3306);
    $dbname = (string) ($local['dbname'] ?? getenv('VELARY_DB_NAME') ?: 'velary');
    $user = (string) ($local['username'] ?? getenv('VELARY_DB_USER') ?: 'root');
    $password = (string) ($local['password'] ?? getenv('VELARY_DB_PASSWORD') ?: '');

    if (!preg_match('/^[a-zA-Z0-9_]+$/', $dbname)) {
        throw new RuntimeException('Nome de banco inválido na configuração do Velary.');
    }

    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $dbname);
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    $pdo->exec("SET time_zone = '-03:00'");
    return $pdo;
}
