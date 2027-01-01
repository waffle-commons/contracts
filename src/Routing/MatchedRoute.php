<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Routing;

/**
 * One route of the router's table: the controller method it calls, its path pattern, name, priority and HTTP
 * methods.
 *
 * It plays two roles. {@see RouterInterface::getRoutes()} lists the table's entries, whose `$params` are empty;
 * {@see RouterInterface::matchRequest()} returns the entry that matched, copied by {@see self::withParams()} with
 * the request's path values. Construction happens at the router boundary (a trusted producer), so validation via
 * Property Hooks is intentionally absent on this DTO.
 */
final readonly class MatchedRoute
{
    /**
     * @param class-string          $className FQCN of the controller bound to this route.
     * @param non-empty-string      $method    Method name on the controller.
     * @param array<string, string> $arguments The controller method's parameters, read from its signature at
     *                                         discovery: parameter name to declared type name (`'id' => 'int'`).
     *                                         A parameter without a single named type is not listed.
     * @param non-falsy-string      $path      Route path pattern (e.g. "/users/{id}"), the class prefix included.
     * @param non-falsy-string      $name      The composed route name,
     *                                         `<class-level name or 'default'>_<method-level name or 'default'>`
     *                                         (see the `#[Route]` attribute).
     * @param array<string, string> $params    The request's path values, placeholder name to path segment; empty
     *                                         in a route-table entry.
     * @param int                   $priority  Higher matches first; negative values (e.g. -1000)
     *                                         flag catch-all routes that must match last.
     * @param list<string>          $methods   Allowed HTTP methods as discovery normalised them (upper-case, no
     *                                         duplicates); an empty list accepts every method.
     */
    public function __construct(
        public string $className,
        public string $method,
        public array $arguments,
        public string $path,
        public string $name,
        public array $params = [],
        public int $priority = 0,
        public array $methods = [],
    ) {}

    /**
     * Returns a copy carrying the request's path values, every other field intact: the router turns a route-table
     * entry into the match result with it.
     *
     * @param array<string, string> $params Placeholder name to path segment.
     */
    public function withParams(array $params): self
    {
        return clone($this, ['params' => $params]);
    }
}
