<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Pipeline;

use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * The ordered collection of PSR-15 middlewares the HTTP pipeline runs, so the application (or plugins) can
 * inject behaviours before processing starts.
 *
 * Assembled at boot: add and prepend before the first {@see self::createHandler()}; an implementation may refuse
 * a later change with a \RuntimeException.
 */
interface MiddlewareStackInterface
{
    /**
     * Adds a middleware to the end of the stack (executed last before the controller).
     *
     * @throws \RuntimeException When the stack no longer accepts changes.
     */
    public function add(MiddlewareInterface $middleware): static;

    /**
     * Adds a middleware to the beginning of the stack (executed first).
     * Useful for critical middlewares (e.g., ErrorHandler, Logger).
     *
     * @throws \RuntimeException When the stack no longer accepts changes.
     */
    public function prepend(MiddlewareInterface $middleware): static;

    /**
     * Returns the middlewares of the stack.
     *
     * @return list<MiddlewareInterface> In execution order.
     */
    public function getMiddlewares(): array;

    /**
     * Creates a PSR-15 request handler that runs this stack.
     *
     * Called once per request; the handler runs the stack as it stood then.
     *
     * @param RequestHandlerInterface $fallbackHandler The handler to call when the stack is exhausted.
     */
    public function createHandler(RequestHandlerInterface $fallbackHandler): RequestHandlerInterface;
}
