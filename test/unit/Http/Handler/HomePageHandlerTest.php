<?php

declare(strict_types=1);

namespace AppTest\Http\Handler;

use App\Http\Handler\HomePageHandler;
use Laminas\Diactoros\Response\HtmlResponse;
use Laminas\Diactoros\Response\JsonResponse;
use Mezzio\Template\TemplateRendererInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ServerRequestInterface;

use function json_decode;

use const JSON_THROW_ON_ERROR;

#[CoversClass(HomePageHandler::class)]
#[CoversMethod(HomePageHandler::class, 'handle')]
final class HomePageHandlerTest extends TestCase
{
    #[Test]
    public function returnsHtmlResponseWhenTemplateRendererProvided(): void
    {
        $renderer = $this->createMock(TemplateRendererInterface::class);
        $renderer
            ->expects($this->once())
            ->method('render')
            ->with('app::home-page', ['message' => 'Welcome to Mezzio!'])
            ->willReturn('');

        $homePage = new HomePageHandler(
            $renderer,
        );

        $response = $homePage->handle(
            $this->createStub(ServerRequestInterface::class),
        );

        static::assertInstanceOf(HtmlResponse::class, $response);
    }

    #[Test]
    public function returnsJsonResponseWhenNoTemplateRendererProvided(): void
    {
        $homePage = new HomePageHandler(
            null,
        );
        $response = $homePage->handle(
            $this->createStub(ServerRequestInterface::class),
        );

        static::assertInstanceOf(JsonResponse::class, $response);
        static::assertSame(
            ['message' => 'Welcome to Mezzio!'],
            json_decode((string) $response->getBody(), associative: true, flags: JSON_THROW_ON_ERROR),
        );
    }
}
