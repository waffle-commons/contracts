<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Routing\Attribute;

use Attribute;

/**
 * Declares a route: on a controller class, what its routes share; on one of its methods, the route itself.
 *
 * Route discovery makes one route of each method that carries `#[Route]`. The class must carry one too, or discovery
 * refuses it rather than lose the route:
 *  - the class-level attribute gives the path prefix, the name prefix and the default priority; its `methods` are
 *    ignored;
 *  - the method-level attribute gives the rest of the path (joined to the prefix with a single `/`), the HTTP
 *    methods, the name suffix, and a priority that replaces the class default unless it is 0.
 *
 * The route's name is composed as `<class-level name or 'default'>_<method-level name or 'default'>`:
 * `#[Route('/users', name: 'user')]` on the class and `#[Route('/{id}', name: 'show')]` on a method give the route
 * `/users/{id}` named `user_show` ({@see \Waffle\Commons\Contracts\Routing\MatchedRoute::$name}).
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
final readonly class Route
{
    /**
     * @param string            $path      The route path or pattern (e.g. `/users/{id}`); on the class, the prefix.
     * @param list<string>      $methods   Allowed HTTP methods (e.g. ['GET', 'POST']). Discovery upper-cases them
     *                                     and drops duplicates; an empty list accepts every method.
     * @param string|null       $name      This attribute's part of the composed route name; null gives `default`.
     * @param list<object>|null $arguments Read by nothing (see the property).
     * @param int               $priority  Match priority, higher evaluated first; on the class, the default of its
     *                                     routes.
     */
    public function __construct(
        public string $path,
        public array $methods = ['GET'],
        public ?string $name = null,
        /**
         * @deprecated since 0.1.0-beta8: discovery never reads it, as it takes each argument's name and type from
         *             the method signature; use the signature and drop `arguments:`; removed in 1.0.0-RC1.
         */
        public ?array $arguments = null,
        public int $priority = 0,
    ) {}
}
