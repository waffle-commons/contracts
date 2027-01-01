<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Routing;

use Psr\Http\Message\ServerRequestInterface;
use Waffle\Commons\Contracts\Container\ContainerInterface;
use Waffle\Commons\Contracts\Routing\Exception\MethodNotAllowedExceptionInterface;

/**
 * The application's route table: matches a request to its route, and lists every route.
 *
 * Reverse routing, if it comes, comes as a separate interface, never as a new method here.
 */
interface RouterInterface
{
    /**
     * Builds the route table.
     *
     * @deprecated since 0.1.0-beta8: nothing boots a router through the contract, and no implementation reads the
     *             container; use the concrete router's own boot(); removed in 1.0.0-RC1.
     */
    public function boot(ContainerInterface $container): static;

    /**
     * Matches the request against the route table, in match order (see {@see self::getRoutes()}). A route that
     * serves GET also serves HEAD.
     *
     * @return MatchedRoute|null The matched route, carrying the request's path values; null when no route matches
     *                           the request path.
     *
     * @throws MethodNotAllowedExceptionInterface When routes match the path but none accepts the request method;
     *                                            it lists the allowed methods.
     */
    public function matchRequest(ServerRequestInterface $request): ?MatchedRoute;

    /**
     * @return list<MatchedRoute> Every route, in match order: priority descending, declaration order within a
     *                            priority. Empty until the router is booted.
     */
    public function getRoutes(): array;
}
