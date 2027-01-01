<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\ErrorHandler;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Throwable;

/**
 * Defines a strategy for rendering exceptions into HTTP responses.
 * Implementations can handle JSON (RFC 7807), HTML, or plain text depending on negotiation.
 */
interface ErrorRendererInterface
{
    /**
     * Renders a throwable into a PSR-7 Response.
     *
     * Never throws: it is the error handler's last resort.
     *
     * Status: 422 for a ValidationExceptionInterface; else the exception code when it is 400 to 599; else 404
     * for a RouteNotFoundExceptionInterface, 405 for a MethodNotAllowedExceptionInterface, 400 for an
     * \InvalidArgumentException, 500 otherwise.
     *
     * Outside debug, the body carries an exception's message only for the client-facing markers (validation,
     * route not found, method not allowed).
     *
     * @param Throwable $e The caught exception.
     * @param ServerRequestInterface $request The request that caused the error (for content negotiation).
     *
     * @see \Waffle\Commons\Contracts\Exception\Validation\ValidationExceptionInterface
     * @see \Waffle\Commons\Contracts\Routing\Exception\RouteNotFoundExceptionInterface
     * @see \Waffle\Commons\Contracts\Routing\Exception\MethodNotAllowedExceptionInterface
     */
    public function render(Throwable $e, ServerRequestInterface $request): ResponseInterface;
}
