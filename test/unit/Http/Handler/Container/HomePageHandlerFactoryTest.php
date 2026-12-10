<?php

declare(strict_types=1);

namespace AppTest\Http\Handler\Container;

use App\Http\Handler\Container\HomePageHandlerFactory;
use App\Http\Handler\HomePageHandler;
use AppTest\InMemoryContainer;
use Laminas\Diactoros\Response\HtmlResponse;
use Laminas\Diactoros\Response\JsonResponse;
use Mezzio\Template\TemplateRendererInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ServerRequestInterface;

#[CoversClass(HomePageHandlerFactory::class)]
#[CoversMethod(HomePageHandlerFactory::class, '__invoke')]
final class HomePageHandlerFactoryTest extends TestCase
{
    #[Test]
    public function factoryWithoutTemplate(): void
    {
        $container = new InMemoryContainer();

        $factory  = new HomePageHandlerFactory();
        $homePage = $factory($container);

        static::assertInstanceOf(HomePageHandler::class, $homePage);
        static::assertInstanceOf(
            JsonResponse::class,
            $homePage->handle($this->createStub(ServerRequestInterface::class)),
        );
    }

    #[Test]
    public function factoryWithTemplate(): void
    {
        $container = new InMemoryContainer();
        $container->setService(TemplateRendererInterface::class, $this->createStub(TemplateRendererInterface::class));

        $factory  = new HomePageHandlerFactory();
        $homePage = $factory($container);

        static::assertInstanceOf(HomePageHandler::class, $homePage);
        static::assertInstanceOf(
            HtmlResponse::class,
            $homePage->handle($this->createStub(ServerRequestInterface::class)),
        );
    }
}
