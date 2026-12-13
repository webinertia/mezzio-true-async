<?php

declare(strict_types=1);

/*
 * This file is part of the Mezzio True Async Skeleton App.
 *
 * Copyright (c) 2025-2026 Joey Smith <jsmith@webinertia.net>
 * and contributors.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use PhpDb\Adapter\AdapterInterface;
use PhpDb\Mysql\Pdo\Driver;


$env = static fn(string $name, string $default): string => getenv($name) ?: $default;

// Pooling is a TrueAsync PDO feature. Without the extension the constants do not
// exist, so a plain connection is used and the option block stays empty. CI and any
// PHP-FPM host take that branch.
$pool = defined(constant_name: 'PDO::ATTR_POOL_ENABLED')
    ? [
        PDO::ATTR_POOL_ENABLED              => true,
        PDO::ATTR_POOL_MIN                  => 0,
        PDO::ATTR_POOL_MAX                  => 10,
        PDO::ATTR_POOL_HEALTHCHECK_INTERVAL => 30_000,
    ]
    : [];

return [
    AdapterInterface::class => [
        'driver'     => Driver::class,
        'connection' => [
            'dbname'   => $env('APP_DB_NAME', 'webware'),
            'host'     => $env('APP_DB_HOST', '127.0.0.1'),
            'port'     => $env('APP_DB_PORT', '3306'),
            'username' => $env('APP_DB_USER', 'webware'),
            'password' => $env('APP_DB_PASSWORD', 'webware'),
            'charset'  => 'utf8mb4',
            // phpdb-mysql passes driver_options straight to new PDO() and supplies no pool
            // defaults of its own, so the host decides. Without the pool, concurrent
            // coroutines share one connection and colliding unbuffered result sets fail
            // with SQLSTATE HY000 2014.
            'driver_options' => $pool,
        ],
    ],
];