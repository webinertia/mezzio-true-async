<?php

declare(strict_types=1);

namespace AppTest\Http\Middleware;

use App\Http\Middleware\PingCountMiddleware;
use App\Query\PingCountQuery;
use Laminas\Diactoros\Response\TextResponse;
use Laminas\Diactoros\ServerRequest;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Webware\MessageBus\MessageBusInterface;
use Webware\MessageBus\MessageStatus;
use Webware\MessageBus\Query\QueryResult;

#[CoversClass(PingCountMiddleware::class)]
final class PingCountMiddlewareTest extends TestCase
{
    #[Test]
    public function itPutsTheQueryResultOnTheRequest(): void
    {
        $bus = $this->createStub(MessageBusInterface::class);
        $bus->method('handle')->willReturnCallback(
            static fn(PingCountQuery $query): QueryResult => new QueryResult(
                $query,
                MessageStatus::Success,
                11,
            ),
        );

        $handler = new class() implements RequestHandlerInterface {
            public ?ServerRequestInterface $seen = null;

            public function handle(ServerRequestInterface $request): ResponseInterface
            {
                $this->seen = $request;

                return new TextResponse('ok');
            }
        };

        new PingCountMiddleware(
            messageBus: $bus,
        )->process(new ServerRequest(), $handler);

        static::assertSame(11, $handler->seen?->getAttribute(PingCountMiddleware::RESULT_ATTRIBUTE));
    }
}
