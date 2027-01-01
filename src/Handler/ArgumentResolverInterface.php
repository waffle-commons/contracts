<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Handler;

use Psr\Http\Message\ServerRequestInterface;

/**
 * Resolves the arguments of a controller action before the dispatcher calls it.
 */
interface ArgumentResolverInterface
{
    /**
     * Resolves arguments for a controller method.
     *
     * The dispatcher spreads the result into the call, so the list is positional: one entry per parameter of
     * the action, in declaration order, default values included.
     *
     * @param object $controller The controller instance the dispatcher resolved.
     * @param string $method The method name.
     * @param ServerRequestInterface $request The current HTTP request.
     * @param array<string, string> $routeParams The path values of the matched route, by parameter name.
     *
     * @return list<string|int|float|bool|array<array-key, string|int|float|bool|array|object|null>|object|null>
     *         Resolved arguments in order.
     *
     * @throws \Waffle\Commons\Contracts\Exception\Validation\ValidationExceptionInterface When a route value or a
     *         `#[Dto]` body cannot be coerced or hydrated (the error renderer answers 422).
     * @throws \RuntimeException When a parameter has no source.
     */
    public function resolve(
        object $controller,
        string $method,
        ServerRequestInterface $request,
        array $routeParams,
    ): array;
}
