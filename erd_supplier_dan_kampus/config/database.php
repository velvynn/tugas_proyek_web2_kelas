<?php

use Illuminate\Support\Str;

return [
    'default' => env('DB_CONNECTION', 'mysql'),

    'connections' => [
        // Database 1: erd_supplier
        'mysql' => [
            'driver' => 'mysql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'erd_supplier'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                // HAPUS atau COMMENT baris ini
                // PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        // Database 2: kampus_db
        'mysql_kampus' => [
            'driver' => 'mysql',
            'url' => env('DB_KAMPUS_URL'),
            'host' => env('DB_KAMPUS_HOST', '127.0.0.1'),
            'port' => env('DB_KAMPUS_PORT', '3306'),
            'database' => env('DB_KAMPUS_DATABASE', 'kampus_db'),
            'username' => env('DB_KAMPUS_USERNAME', 'root'),
            'password' => env('DB_KAMPUS_PASSWORD', ''),
            'unix_socket' => env('DB_KAMPUS_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                // HAPUS atau COMMENT baris ini juga
                // PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],
    ],

    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],

    'redis' => [
        // ... kode redis tetap sama
    ],
];