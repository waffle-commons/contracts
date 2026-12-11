<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Telemetry\Enum;

use PHPUnit\Framework\Attributes\CoversClass;
use Waffle\Commons\Contracts\Telemetry\Enum\SpanKind;
use Waffle\Commons\Contracts\Telemetry\Enum\SpanStatus;
use WaffleTests\Commons\Contracts\AbstractTestCase;

/**
 * Both enums are closed: their case lists are OpenTelemetry's complete sets, frozen for v1.x.
 */
#[CoversClass(SpanKind::class)]
#[CoversClass(SpanStatus::class)]
final class SpanEnumTest extends AbstractTestCase
{
    public function testSpanKindBackingValues(): void
    {
        static::assertSame(
            ['internal', 'server', 'client', 'producer', 'consumer'],
            array_map(static fn(SpanKind $kind): string => $kind->value, SpanKind::cases()),
        );
    }

    public function testSpanStatusBackingValues(): void
    {
        static::assertSame(
            ['unset', 'ok', 'error'],
            array_map(static fn(SpanStatus $status): string => $status->value, SpanStatus::cases()),
        );
    }
}
