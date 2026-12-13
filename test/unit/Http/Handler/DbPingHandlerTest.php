<?php

declare(strict_types=1);

namespace AppTest\Http\Handler;

use App\Http\Handler\DbPingHandler;
use App\Http\Middleware\PingCountMiddleware;
use Laminas\Diactoros\ServerRequest;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use function json_decode;

use const JSON_THROW_ON_ERROR;

#[CoversClass(DbPingHandler::class)]
final class DbPingHandlerTest extends TestCase
{
    private static function request(int $rows): ServerRequest
    {
        return new ServerRequest()->withAttribute(PingCountMiddleware::RESULT_ATTRIBUTE, $rows);
    }

    #[Test]
    public function itAnswersWithJsonByDefault(): void
    {
        $response = new DbPingHandler()->handle(self::request(
            rows: 7,
        ));

        /** @var array{rows: int} $payload */
        $payload = json_decode((string) $response->getBody(), associative: true, flags: JSON_THROW_ON_ERROR);

        static::assertSame(7, $payload['rows']);
        static::assertStringContainsString('application/json', $response->getHeaderLine('Content-Type'));
    }

    #[Test]
    public function itCastsTheRowCountToAnIntegerInHtml(): void
    {
        $request = new ServerRequest()
            ->withAttribute(PingCountMiddleware::RESULT_ATTRIBUTE, 7.9)
            ->withQueryParams(['format' => 'html']);

        static::assertSame(
            '<!doctype html><html><body><h1>async_ping rows: 7</h1></body></html>',
            (string) new DbPingHandler()
                ->handle($request)
                ->getBody(),
        );
    }

    #[Test]
    public function itRendersHtmlWhenAsked(): void
    {
        $request = self::request(
            rows: 7,
        )
            ->withQueryParams(['format' => 'html']);
        $response = new DbPingHandler()->handle($request);

        static::assertSame(
            '<!doctype html><html><body><h1>async_ping rows: 7</h1></body></html>',
            (string) $response->getBody(),
        );
    }

    #[Test]
    public function itReportsZeroRowsWhenTheMiddlewareLeftNoResult(): void
    {
        $request = new ServerRequest();

        /** @var array{rows: int} $payload */
        $payload = json_decode(
            (string) new DbPingHandler()
                ->handle($request)
                ->getBody(),
            associative: true,
            flags: JSON_THROW_ON_ERROR,
        );

        static::assertSame(0, $payload['rows']);
        static::assertSame(
            '<!doctype html><html><body><h1>async_ping rows: 0</h1></body></html>',
            (string) new DbPingHandler()
                ->handle($request->withQueryParams(['format' => 'html']))
                ->getBody(),
        );
    }
}
