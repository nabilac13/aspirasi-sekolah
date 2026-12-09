<?php
declare(strict_types=1);

function database(): PDO
{
    static $connection = null;
    if ($connection instanceof PDO) {
        return $connection;
    }

    $localConfig = [];
    $localConfigPath = __DIR__ . '/config.local.php';
    if (is_file($localConfigPath)) {
        $loadedConfig = require $localConfigPath;
        if (!is_array($loadedConfig)) {
            throw new PDOException('config.local.php must return an array.');
        }
        $localConfig = $loadedConfig;
    }

    $readSetting = static function (string $environmentName, string $configName, string $default) use ($localConfig): string {
        $environmentValue = getenv($environmentName);
        if ($environmentValue !== false && $environmentValue !== '') {
            return $environmentValue;
        }

        $configValue = $localConfig[$configName] ?? null;
        return is_string($configValue) && $configValue !== '' ? $configValue : $default;
    };

    $host = $readSetting('ASPIRASI_DB_HOST', 'host', 'localhost');
    $name = $readSetting('ASPIRASI_DB_NAME', 'name', 'pengaduan_sarana_sekolah');
    $username = $readSetting('ASPIRASI_DB_USER', 'username', 'root');
    $password = $readSetting('ASPIRASI_DB_PASS', 'password', '');
    $port = $readSetting('ASPIRASI_DB_PORT', 'port', '');
    $configuredPort = $localConfig['port'] ?? null;
    if ($port === '' && is_int($configuredPort) && $configuredPort > 0) {
        $port = (string) $configuredPort;
    }
    $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";
    if ($port !== '') {
        $dsn .= ";port={$port}";
    }

    $connection = new PDO(
        $dsn,
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    return $connection;
}
