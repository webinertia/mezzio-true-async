<?php

declare(strict_types=1);

namespace AppTestIntegration;

use App\Http\Handler\Container\HomePageHandlerFactory;
use App\Http\Handler\HomePageHandler;
use App\RouteProvider;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;

use function is_file;
use function unlink;

#[CoversClass(HomePageHandler::class)]
final class ContainerWiringTest extends TestCase
{
    #[Test]
    public function configProviderWiresApplicationServices(): void
    {
        $cache = __DIR__ . '/../../data/cache/config-cache.php';
        if (is_file($cache)) {
            unlink($cache);
        }

        $container = require __DIR__ . '/../../config/container.php';

        static::assertInstanceOf(ContainerInterface::class, $container);
        static::assertInstanceOf(HomePageHandler::class, $container->get(HomePageHandler::class));
        static::assertInstanceOf(RouteProvider::class, $container->get(RouteProvider::class));

        $config = $container->get('config');
        static::assertIsArray($config);
        static::assertSame(
            HomePageHandlerFactory::class,
            $config['dependencies']['factories'][HomePageHandler::class] ?? null,
        );
    }
}
