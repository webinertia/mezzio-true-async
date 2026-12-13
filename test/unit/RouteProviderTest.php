<?php

declare(strict_types=1);

namespace AppTest;

use App\Http\Handler\DbPingHandler;
use App\Http\Handler\HomePageHandler;
use App\Http\Handler\PingHandler;
use App\RouteProvider;
use Mezzio\MiddlewareFactoryInterface;
use Mezzio\Router\Route;
use Mezzio\Router\RouteCollectorInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Server\MiddlewareInterface;

#[CoversClass(RouteProvider::class)]
#[CoversMethod(RouteProvider::class, 'registerRoutes')]
final class RouteProviderTest extends TestCase
{
    #[Test]
    public function registersTheHomePingAndDatabaseRoutes(): void
    {
        $middleware = $this->createStub(MiddlewareInterface::class);

        /** @var list<mixed> $prepared */
        $prepared = [];

        $factory = $this->createStub(MiddlewareFactoryInterface::class);
        $factory
            ->method('prepare')
            ->willReturnCallback(
                static function (mixed $candidate) use (&$prepared, $middleware): MiddlewareInterface {
                    $prepared[] = $candidate;

                    return $middleware;
                },
            );

        /** @var list<array{string, string|null}> $registered */
        $registered = [];

        $collector = $this->createMock(RouteCollectorInterface::class);
        $collector
            ->expects($this->exactly(3))
            ->method('get')
            ->willReturnCallback(
                static function (string $path, MiddlewareInterface $mw, ?string $name = null) use (
                    &$registered,
                ): Route {
                    $registered[] = [$path, $name];

                    return new Route($path, $mw, ['GET'], $name);
                },
            );

        new RouteProvider()->registerRoutes($collector, $factory);

        static::assertSame(
            [['/', 'home'], ['/ping', 'api.ping'], ['/db', 'api.db']],
            $registered,
        );
        static::assertSame([HomePageHandler::class, PingHandler::class, DbPingHandler::class], $prepared);
    }
}
