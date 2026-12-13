<?php

declare(strict_types=1);

/**
 * This file is part of the Webware Mezzio True Async package.
 *
 * Copyright (c) 2026 Joey Smith <jsmith@webinertia.net>
 * and contributors.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App;

use Mezzio\Exception\InvalidMiddlewareException;
use Mezzio\MiddlewareFactoryInterface;
use Mezzio\Router\RouteCollectorInterface;
use Mezzio\Router\RouteProviderInterface;
use Override;

final class RouteProvider implements RouteProviderInterface
{
    /** @throws InvalidMiddlewareException */
    #[Override]
    public function registerRoutes(
        RouteCollectorInterface $routeCollector,
        MiddlewareFactoryInterface $middlewareFactory,
    ): void {
        $routeCollector->get(
            '/',
            $middlewareFactory->prepare(
                Http\Handler\HomePageHandler::class,
            ),
            'home',
        );

        $routeCollector->get(
            '/ping',
            $middlewareFactory->prepare(
                Http\Handler\PingHandler::class,
            ),
            'api.ping',
        );

        $routeCollector->get(
            '/db',
            $middlewareFactory->prepare(
                Http\Handler\DbPingHandler::class,
            ),
            'api.db',
        );
    }
}
