<?php
declare(strict_types=1);

/*
 * Database connection only.
 * Install the schema explicitly using config/schema.sql.
 * Local credentials belong in config/database.local.php (ignored by Git).
 */
$localConfigPath = __DIR__ . '/database.local.php';
$localConfig = is_file($localConfigPath) ? require $localConfigPath : [];

if (!is_array($localConfig)) {
    error_log('Database configuration file must return an array.');
    http_response_code(500);
    exit('La configuración local de la base de datos no es válida.');
}

$readSetting = static function (string $key, string $environmentKey, string $default) use ($localConfig): string {
    $environmentValue = getenv($environmentKey);
    if ($environmentValue !== false && $environmentValue !== '') {
        return $environmentValue;
    }
    return (string) ($localConfig[$key] ?? $default);
};

$host = $readSetting('host', 'DB_HOST', '127.0.0.1');
$dbname = $readSetting('dbname', 'DB_NAME', 'gestion_eventos');
$username = $readSetting('username', 'DB_USER', 'root');
$password = $readSetting('password', 'DB_PASSWORD', '');

$dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $dbname);

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $exception) {
    error_log('Database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('No fue posible conectar con la base de datos. Revisa la configuración local.');
}
