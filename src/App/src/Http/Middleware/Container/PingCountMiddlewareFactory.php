<?php

declare(strict_types=1);

namespace App\Http\Middleware\Container;

use App\Http\Middleware\PingCountMiddleware;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Webware\MessageBus\MessageBusInterface;

final class PingCountMiddlewareFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): PingCountMiddleware
    {
        $bus = $container->get(MessageBusInterface::class);

        return new PingCountMiddleware($bus);
    }
}
