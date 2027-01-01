<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Reactive;

use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionClass;
use Waffle\Commons\Contracts\Reactive\Attribute\Broadcast;
use Waffle\Commons\Contracts\Reactive\BroadcastBufferInterface;
use Waffle\Commons\Contracts\Reactive\BroadcastTransportInterface;
use Waffle\Commons\Contracts\Reactive\MutationRecord;
use WaffleTests\Commons\Contracts\AbstractTestCase;

/**
 * SPK-02's no-go verdict (2026-12-05): every Reactive contract symbol is deprecated in 0.1.0-beta8 and removed in
 * 1.0.0-RC1. PHP refuses the native attribute on classes and interfaces, so the marker is the docblock tag the RC1
 * removal check searches for.
 *
 * @deprecated tests the SPK-02 surface, deprecated in 0.1.0-beta8; removed with it in 1.0.0-RC1
 */
final class ReactiveDeprecationTest extends AbstractTestCase
{
    /**
     * @return iterable<string, array{class-string}>
     */
    public static function reactiveSymbols(): iterable
    {
        yield 'Broadcast' => [Broadcast::class];
        yield 'BroadcastBufferInterface' => [BroadcastBufferInterface::class];
        yield 'BroadcastTransportInterface' => [BroadcastTransportInterface::class];
        yield 'MutationRecord' => [MutationRecord::class];
    }

    /**
     * @param class-string $symbol
     */
    #[DataProvider('reactiveSymbols')]
    public function testCarriesTheNoGoDeprecation(string $symbol): void
    {
        $docComment = new ReflectionClass($symbol)->getDocComment();

        static::assertIsString($docComment);
        static::assertStringContainsString(
            "@deprecated since 0.1.0-beta8: SPK-02's no-go verdict of 2026-12-05",
            $docComment,
        );
        static::assertStringContainsString('removed in 1.0.0-RC1', $docComment);
    }
}
