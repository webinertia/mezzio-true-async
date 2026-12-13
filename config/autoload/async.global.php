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

return [
    'http-server' => [
        // The extension serves these itself, before the PHP handler runs. Without the
        // mount every asset request falls through to the pipeline and 404s.
        'static' => [
            [
                'prefix' => '/assets/',
                'root'   => 'public/assets',
            ],
        ],
    ],
];
