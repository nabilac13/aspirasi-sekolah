<?php
declare(strict_types=1);

function database(): PDO
{
    static $connection = null;
    if ($connection instanceof PDO) {
        return $connection;
    }

    $host = getenv('ASPIRASI_DB_HOST');
    $name = getenv('ASPIRASI_DB_NAME');
    $username = getenv('ASPIRASI_DB_USER');
    $password = getenv('ASPIRASI_DB_PASS');

    $host = $host === false || $host === '' ? 'localhost' : $host;
    $name = $name === false || $name === '' ? 'pengaduan_sarana_sekolah' : $name;
    $username = $username === false ? 'root' : $username;
    $password = $password === false ? '' : $password;

    $connection = new PDO(
        "mysql:host={$host};dbname={$name};charset=utf8mb4",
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
