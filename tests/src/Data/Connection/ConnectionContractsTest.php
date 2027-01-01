<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Data\Connection;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionClass;
use ReflectionMethod;
use Waffle\Commons\Contracts\Data\Connection\ConnectionInterface;
use Waffle\Commons\Contracts\Data\Connection\ConnectionPoolInterface;
use Waffle\Commons\Contracts\Data\Connection\RedisConnectionPoolInterface;
use Waffle\Commons\Contracts\Data\Connection\RelationalConnectionPoolInterface;
use Waffle\Commons\Contracts\Service\ResettableInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

/**
 * The frozen connection seams: a lease declares only its liveness probe, and every pool is resettable.
 */
#[CoversNothing]
final class ConnectionContractsTest extends AbstractTestCase
{
    public function testALeaseDeclaresOnlyItsLivenessProbe(): void
    {
        $methods = array_map(
            static fn(ReflectionMethod $method): string => $method->getName(),
            new ReflectionClass(ConnectionInterface::class)->getMethods(),
        );

        static::assertSame(['isAlive'], $methods);
    }

    /**
     * @return iterable<string, array{class-string}>
     */
    public static function pools(): iterable
    {
        yield 'the backend-neutral pool' => [ConnectionPoolInterface::class];
        yield 'the relational pool' => [RelationalConnectionPoolInterface::class];
        yield 'the Redis pool' => [RedisConnectionPoolInterface::class];
    }

    /**
     * @param class-string $pool
     */
    #[DataProvider('pools')]
    public function testEveryPoolIsResettable(string $pool): void
    {
        static::assertTrue(is_subclass_of($pool, ResettableInterface::class));
    }
}
