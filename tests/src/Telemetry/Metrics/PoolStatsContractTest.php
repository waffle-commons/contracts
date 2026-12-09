<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Telemetry\Metrics;

use PHPUnit\Framework\Attributes\CoversNothing;
use ReflectionClass;
use ReflectionNamedType;
use Waffle\Commons\Contracts\Telemetry\Metrics\PoolStatsInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

/**
 * The frozen pool statistics: three counts, each named as the quantity it returns.
 */
#[CoversNothing]
final class PoolStatsContractTest extends AbstractTestCase
{
    public function testEveryCountIsANamedQuantity(): void
    {
        $names = [];
        foreach (new ReflectionClass(PoolStatsInterface::class)->getMethods() as $method) {
            $names[] = $method->getName();

            $type = $method->getReturnType();
            static::assertInstanceOf(ReflectionNamedType::class, $type);
            static::assertSame('int', $type->getName());
        }

        static::assertSame(['activeLeases', 'idleConnections', 'capacity'], $names);
    }
}
