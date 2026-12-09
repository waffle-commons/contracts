<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\EventDispatcher;

use Override;
use PHPUnit\Framework\Attributes\CoversNothing;
use Psr\EventDispatcher\EventDispatcherInterface as PsrEventDispatcherInterface;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use Waffle\Commons\Contracts\EventDispatcher\EventDispatcherInterface;
use Waffle\Commons\Contracts\EventDispatcher\EventListenerInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

/**
 * The frozen event seams: PSR-14's dispatcher with a native return, a method-less listener marker, and no parallel
 * listener-provider abstraction.
 */
#[CoversNothing]
final class EventDispatcherContractsTest extends AbstractTestCase
{
    /** The listener provider removed before the beta8 tag: providers implement PSR-14's interface. */
    private const string REMOVED_PROVIDER = 'Waffle\Commons\Contracts\EventDispatcher\ListenerProviderInterface';

    public function testTheDispatcherRedeclaresPsr14WithANativeObjectReturn(): void
    {
        $dispatch = new ReflectionMethod(EventDispatcherInterface::class, 'dispatch');
        $type = $dispatch->getReturnType();

        static::assertTrue(is_subclass_of(EventDispatcherInterface::class, PsrEventDispatcherInterface::class));
        static::assertCount(1, $dispatch->getAttributes(Override::class));
        static::assertInstanceOf(ReflectionNamedType::class, $type);
        static::assertSame('object', $type->getName());
        static::assertFalse($type->allowsNull());
    }

    public function testTheListenerMarkerDeclaresNoMethod(): void
    {
        static::assertSame([], new ReflectionClass(EventListenerInterface::class)->getMethods());
    }

    public function testListenerProvidersComeFromPsr14Only(): void
    {
        static::assertFalse(interface_exists(self::REMOVED_PROVIDER));
    }
}
