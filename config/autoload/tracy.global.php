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

use Tracy\Debugger;

return [
    Debugger::class => [
        // Tracy reads backwards: Development is false and Production is true, because the value
        // lands in Debugger::$productionMode. The async bar does not consult this key, it renders
        // whenever config['debug'] is true.
        'enable'       => Debugger::Development,
        'dumpTheme'    => 'dark',
        'showLocation' => true,
        'keysToHide'   => [
            'password',
            'pass',
            'secret',
        ],
    ],
];
