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
    public function itRendersHtmlWhenAsked(): void
    {
        $request = self::request(
            rows: 7,
        )
            ->withQueryParams(['format' => 'html']);
        $response = new DbPingHandler()->handle($request);

        static::assertStringContainsString('async_ping rows: 7', (string) $response->getBody());
    }
}
