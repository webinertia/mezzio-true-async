<?php

declare(strict_types=1);

/**
 * This file is part of the Webware Mezzio True Async package.
 *
 * Copyright (c) 2026 Joey Smith <jsmith@webinertia.net>
 * and contributors.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Http\Handler;

use Laminas\Diactoros\Exception\InvalidArgumentException;
use Laminas\Diactoros\Response;
use Mezzio\Template\TemplateRendererInterface;
use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final class HomePageHandler implements RequestHandlerInterface
{
    public function __construct(
        private readonly ?TemplateRendererInterface $template = null,
    ) {}

    /** @throws InvalidArgumentException */
    #[Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $data = [
            'message' => 'Welcome to Mezzio!',
        ];
        if (null === $this->template) {
            return new Response\JsonResponse($data);
        }

        return new Response\HtmlResponse($this->template->render('app::home-page', $data));
    }
}
