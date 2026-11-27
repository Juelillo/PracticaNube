<?php
// Endpoint para el health-check del balanceador: 200 si el servidor y la BD responden.
declare(strict_types=1);
$config = require __DIR__ . '/../config.php';
header('Content-Type: text/plain');
try {
    $pdo = new PDO($config['db']['dsn'], $config['db']['user'], $config['db']['pass'], [PDO::ATTR_TIMEOUT => 2]);
    $pdo->query('SELECT 1');
    echo 'OK ' . $config['server_name'];
} catch (Throwable $e) {
    http_response_code(503);
    echo 'DB DOWN ' . $config['server_name'];
}
