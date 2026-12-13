<?php

declare(strict_types=1);

namespace AppTest\Http\Middleware\Container;

use App\Http\Middleware\Container\PingCountMiddlewareFactory;
use App\Http\Middleware\PingCountMiddleware;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Webware\MessageBus\MessageBusInterface;

#[CoversClass(PingCountMiddlewareFactory::class)]
final class PingCountMiddlewareFactoryTest extends TestCase
{
    #[Test]
    public function itBuildsTheMiddlewareFromTheBus(): void
    {
        $container = $this->createStub(ContainerInterface::class);
        $container->method('get')->willReturn($this->createStub(MessageBusInterface::class));

        static::assertInstanceOf(
            PingCountMiddleware::class,
            new PingCountMiddlewareFactory()($container),
        );
    }
}
