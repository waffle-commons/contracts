<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Handler;

use PHPUnit\Framework\Attributes\CoversNothing;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionType;
use ReflectionUnionType;
use Waffle\Commons\Contracts\Handler\ArgumentResolverInterface;
use Waffle\Commons\Contracts\Handler\ResponseConverterInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

/**
 * The frozen dispatch seams: the resolver works on the resolved controller instance, and the converter takes every
 * controller result but a resource, with no untyped parameter.
 */
#[CoversNothing]
final class HandlerContractsTest extends AbstractTestCase
{
    public function testTheArgumentResolverTakesTheResolvedControllerInstance(): void
    {
        $controller = new ReflectionMethod(ArgumentResolverInterface::class, 'resolve')->getParameters()[0] ?? null;

        static::assertNotNull($controller);
        static::assertSame('controller', $controller->getName());

        $type = $controller->getType();
        static::assertInstanceOf(ReflectionNamedType::class, $type);
        static::assertSame('object', $type->getName());
        static::assertFalse($type->allowsNull());
    }

    public function testTheResponseConverterTakesEveryControllerResultButAResource(): void
    {
        $result = new ReflectionMethod(ResponseConverterInterface::class, 'convert')->getParameters()[0] ?? null;

        static::assertNotNull($result);

        $type = $result->getType();
        static::assertInstanceOf(ReflectionUnionType::class, $type);

        $members = array_map(static fn(ReflectionType $member): string => (string) $member, $type->getTypes());
        sort($members);

        static::assertSame(['array', 'bool', 'float', 'int', 'null', 'object', 'string'], $members);
    }
}
