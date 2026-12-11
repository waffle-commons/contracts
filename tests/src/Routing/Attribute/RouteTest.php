<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Routing\Attribute;

use Attribute;
use ReflectionClass;
use ReflectionProperty;
use stdClass;
use Waffle\Commons\Contracts\Routing\Attribute\Route;
use WaffleTests\Commons\Contracts\AbstractTestCase;

/**
 * Tests for the Route attribute class in contracts.
 */
final class RouteTest extends AbstractTestCase
{
    /**
     * Tests the Route attribute constructor with all its parameters.
     */
    public function testConstructorWithAllParameters(): void
    {
        // --- Arrange ---
        $path = '/items';
        $methods = ['GET', 'POST'];
        $name = 'items_list';
        $priority = 10;

        // --- Act ---
        $route = new Route($path, $methods, $name, priority: $priority);

        // --- Assert ---
        static::assertSame($path, $route->path);
        static::assertSame($methods, $route->methods);
        static::assertSame($name, $route->name);
        static::assertSame($priority, $route->priority);
    }

    /**
     * Tests the constructor with default parameters.
     */
    public function testConstructorWithDefaultParameters(): void
    {
        // --- Arrange ---
        $path = '/default';

        // --- Act ---
        $route = new Route($path);

        // --- Assert ---
        static::assertSame($path, $route->path);
        static::assertSame(['GET'], $route->methods);
        static::assertNull($route->name);
        static::assertSame(0, $route->priority);
    }

    /**
     * A class-level `#[Route]` gives its methods' routes their prefix; a method-level one gives the route.
     */
    public function testTargetsClassesAndMethods(): void
    {
        $attributes = new ReflectionClass(Route::class)->getAttributes(Attribute::class);

        static::assertCount(1, $attributes);
        $attribute = $attributes[0] ?? null;
        static::assertNotNull($attribute);
        static::assertSame(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD, $attribute->newInstance()->flags);
    }

    /**
     * The deprecated `arguments` keeps what the caller passed, a list of objects, until 1.0.0-RC1 removes it.
     *
     * @deprecated tests `Route::$arguments`, deprecated in 0.1.0-beta8; removed with it in 1.0.0-RC1
     */
    public function testKeepsTheDeprecatedArgumentsUntilTheirRemoval(): void
    {
        $arguments = [new stdClass()];

        static::assertSame($arguments, new Route('/items', arguments: $arguments)->arguments);
        static::assertNull(new Route('/items')->arguments);
    }

    public function testArgumentsCarriesItsDeprecation(): void
    {
        $docComment = new ReflectionProperty(Route::class, 'arguments')->getDocComment();

        static::assertIsString($docComment);
        static::assertStringContainsString('@deprecated', $docComment);
        static::assertStringContainsString('removed in 1.0.0-RC1', $docComment);
    }
}
