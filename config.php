<?php
/**
 * Configuración. Cada valor se puede sobreescribir con una variable de entorno,
 * así el MISMO código se copia a todos los servidores y solo cambia el entorno.
 */
return [
    // Nombre que se mostrará en la página. Ponle uno distinto en cada servidor
    // (ej: APP_SERVER_NAME=Servidor-1). Si no se define, se usa el hostname.
    'server_name' => getenv('APP_SERVER_NAME') ?: gethostname(),

    // Base de datos COMPARTIDA por todos los servidores (usuarios + sesiones).
    // Debe ser la misma en todos para que, si un servidor cae, el otro
    // reconozca la sesión y el usuario siga logueado.
    'db' => [
        'dsn'  => getenv('DB_DSN')  ?: 'mysql:host=127.0.0.1;port=3306;dbname=login_app;charset=utf8mb4',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
    ],

    'session_lifetime' => 7200, // segundos (2 horas)
];
