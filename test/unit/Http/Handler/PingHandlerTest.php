<?php

declare(strict_types=1);

namespace AppTest\Http\Handler;

use App\Http\Handler\PingHandler;
use Laminas\Diactoros\Response\JsonResponse;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ServerRequestInterface;

use function json_decode;
use function property_exists;

use const JSON_THROW_ON_ERROR;

#[CoversClass(PingHandler::class)]
#[CoversMethod(PingHandler::class, 'handle')]
final class PingHandlerTest extends TestCase
{
    #[Test]
    public function response(): void
    {
        $pingHandler = new PingHandler();
        $response    = $pingHandler->handle(
            $this->createStub(ServerRequestInterface::class),
        );

        /** @var object{ack: int} $json */
        $json = json_decode(
            json       : (string) $response->getBody(),
            associative: null,
            depth      : 512,
            flags      : JSON_THROW_ON_ERROR,
        );

        static::assertInstanceOf(JsonResponse::class, $response);
        static::assertTrue(property_exists($json, 'ack') && null !== $json->ack);
    }
}
