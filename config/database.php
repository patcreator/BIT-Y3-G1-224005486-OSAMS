<?php
declare(strict_types=1);

/**
 * Database Configuration (PDO MySQL)
 * Online School Alumni Management System
 */

return [
    'driver'   => env_val('DB_CONNECTION', 'mysql'),
    'host'     => env_val('DB_HOST', '127.0.0.1'),
    'port'     => (int) env_val('DB_PORT', '3306'),
    'database' => env_val('DB_DATABASE', 'online_school_alumni'),
    'username' => env_val('DB_USERNAME', 'root'),
    'password' => env_val('DB_PASSWORD', ''),
    'charset'  => env_val('DB_CHARSET', 'utf8mb4'),
];
