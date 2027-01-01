<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Routing;

use ReflectionMethod;
use Waffle\Commons\Contracts\Routing\RouterInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

final class RouterInterfaceTest extends AbstractTestCase
{
    /**
     * An interface method takes the docblock tag: the native attribute would never fire, since every call reaches
     * the implementation.
     */
    public function testBootCarriesItsDeprecation(): void
    {
        $docComment = new ReflectionMethod(RouterInterface::class, 'boot')->getDocComment();

        static::assertIsString($docComment);
        static::assertStringContainsString('@deprecated', $docComment);
        static::assertStringContainsString('removed in 1.0.0-RC1', $docComment);
    }
}
