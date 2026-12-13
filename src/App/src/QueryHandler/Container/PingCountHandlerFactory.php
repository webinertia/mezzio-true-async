<?php

declare(strict_types=1);

namespace App\QueryHandler\Container;

use App\QueryHandler\PingCountHandler;
use PhpDb\Adapter\AdapterInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

final class PingCountHandlerFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): PingCountHandler
    {
        $adapter = $container->get(AdapterInterface::class);

        return new PingCountHandler($adapter);
    }
}
