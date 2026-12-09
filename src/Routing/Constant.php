<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Routing;

/**
 * HTTP method names, as `#[Route(methods: [...])]` declares them: upper-case tokens.
 *
 * Final, like every constant holder in contracts: a constant can be added (HEAD and OPTIONS, say), never redefined
 * by a subclass.
 */
final class Constant
{
    public const string METHOD_GET = 'GET';
    public const string METHOD_POST = 'POST';
    public const string METHOD_PUT = 'PUT';
    public const string METHOD_PATCH = 'PATCH';
    public const string METHOD_DELETE = 'DELETE';
}
