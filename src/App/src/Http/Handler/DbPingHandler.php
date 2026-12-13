<?php

declare(strict_types=1);

namespace App\Http\Handler;

use App\Http\Middleware\PingCountMiddleware;
use Laminas\Diactoros\Exception\InvalidArgumentException;
use Laminas\Diactoros\Response\HtmlResponse;
use Laminas\Diactoros\Response\JsonResponse;
use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final class DbPingHandler implements RequestHandlerInterface
{
    /** @throws InvalidArgumentException */
    #[Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        /** @var mixed $rows */
        $rows = $request->getAttribute(PingCountMiddleware::RESULT_ATTRIBUTE, 0);

        if ('html' === ($request->getQueryParams()['format'] ?? null)) {
            return new HtmlResponse(
                '<!doctype html><html><body><h1>async_ping rows: ' . (int) $rows . '</h1></body></html>',
            );
        }

        return new JsonResponse(['rows' => $rows]);
    }
}
