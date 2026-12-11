<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Routing;

use Waffle\Commons\Contracts\Routing\MatchedRoute;
use WaffleTests\Commons\Contracts\AbstractTestCase;

final class MatchedRouteTest extends AbstractTestCase
{
    public function testConstructorAssignsEveryField(): void
    {
        $route = new MatchedRoute(
            className: 'App\\Controller\\UserController',
            method: 'show',
            arguments: ['id' => 'int'],
            path: '/users/{id}',
            name: 'user.show',
            params: ['id' => '42'],
            priority: 10,
            methods: ['GET', 'PUT'],
        );

        static::assertSame('App\\Controller\\UserController', $route->className);
        static::assertSame('show', $route->method);
        static::assertSame(['id' => 'int'], $route->arguments);
        static::assertSame('/users/{id}', $route->path);
        static::assertSame('user.show', $route->name);
        static::assertSame(['id' => '42'], $route->params);
        static::assertSame(10, $route->priority);
        static::assertSame(['GET', 'PUT'], $route->methods);
    }

    public function testParamsDefaultsToEmptyArrayAndPriorityToZero(): void
    {
        $route = new MatchedRoute(
            className: 'App\\Controller\\HomeController',
            method: 'index',
            arguments: [],
            path: '/',
            name: 'home',
        );

        static::assertSame([], $route->params);
        static::assertSame(0, $route->priority);
        static::assertSame([], $route->methods, 'no declared method: the route accepts every method');
    }

    public function testWithParamsReturnsNewInstanceAndLeavesOriginalUntouched(): void
    {
        $original = new MatchedRoute(
            className: 'App\\Controller\\HomeController',
            method: 'index',
            arguments: ['locale' => 'string'],
            path: '/{locale}',
            name: 'home',
            priority: -1000,
            methods: ['GET', 'HEAD'],
        );

        $hydrated = $original->withParams(['locale' => 'fr']);

        static::assertNotSame($original, $hydrated);
        static::assertSame([], $original->params, 'original params must be untouched');
        static::assertSame(['locale' => 'fr'], $hydrated->params);
        static::assertSame($original->className, $hydrated->className);
        static::assertSame($original->method, $hydrated->method);
        static::assertSame($original->arguments, $hydrated->arguments);
        static::assertSame($original->path, $hydrated->path);
        static::assertSame($original->name, $hydrated->name);
        static::assertSame(-1000, $hydrated->priority, 'priority survives withParams() roundtrip');
        static::assertSame(['GET', 'HEAD'], $hydrated->methods, 'methods survive withParams() roundtrip');
    }

    public function testWithParamsKeepsEveryOtherField(): void
    {
        $original = new MatchedRoute(
            className: 'App\\Controller\\UserController',
            method: 'show',
            arguments: ['id' => 'int'],
            path: '/users/{id}',
            name: 'user.show',
            params: ['id' => '1'],
            priority: 7,
            methods: ['GET'],
        );

        $hydrated = $original->withParams(['id' => '42']);

        $expected = get_object_vars($original);
        $expected['params'] = ['id' => '42'];
        static::assertSame($expected, get_object_vars($hydrated));
    }
}
