<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Query\PingCountQuery;
use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Webware\MessageBus\MessageBusInterface;

final readonly class PingCountMiddleware implements MiddlewareInterface
{
    public const string RESULT_ATTRIBUTE = 'ping_count';

    public function __construct(
        private MessageBusInterface $messageBus,
    ) {}

    #[Override]
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $result = $this->messageBus->handle(new PingCountQuery());

        return $handler->handle($request->withAttribute(self::RESULT_ATTRIBUTE, $result->getResult()));
    }
}
