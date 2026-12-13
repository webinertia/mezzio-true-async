<?php

declare(strict_types=1);

namespace AppTest\QueryHandler\Container;

use App\QueryHandler\Container\PingCountHandlerFactory;
use App\QueryHandler\PingCountHandler;
use PhpDb\Adapter\AdapterInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;

#[CoversClass(PingCountHandlerFactory::class)]
final class PingCountHandlerFactoryTest extends TestCase
{
    #[Test]
    public function itBuildsTheHandlerFromTheAdapter(): void
    {
        $container = $this->createStub(ContainerInterface::class);
        $container->method('get')->willReturn($this->createStub(AdapterInterface::class));

        static::assertInstanceOf(
            PingCountHandler::class,
            new PingCountHandlerFactory()($container),
        );
    }
}
