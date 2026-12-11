<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Container;

use Psr\Container\ContainerExceptionInterface as PsrContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface as PsrNotFoundExceptionInterface;
use ReflectionClass;
use ReflectionMethod;
use RuntimeException;
use Throwable;
use Waffle\Commons\Contracts\Container\CompilableContainerInterface;
use Waffle\Commons\Contracts\Container\CompiledContainerInterface;
use Waffle\Commons\Contracts\Container\ContainerInterface;
use Waffle\Commons\Contracts\Container\Exception\ContainerExceptionInterface;
use Waffle\Commons\Contracts\Container\Exception\NotFoundExceptionInterface;
use Waffle\Commons\Contracts\Container\LockableContainerInterface;
use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

/**
 * Pins the v1 shape of the container contracts: signatures, the exception hierarchy and the `@internal` seams.
 */
final class ContainerContractsTest extends AbstractTestCase
{
    public function testGetReturnsAnObject(): void
    {
        static::assertSame('object', (string) new ReflectionMethod(ContainerInterface::class, 'get')->getReturnType());
    }

    public function testSetTakesAnInstanceAFactoryOrAClassName(): void
    {
        $concrete = new ReflectionMethod(ContainerInterface::class, 'set')->getParameters()[1] ?? null;

        static::assertNotNull($concrete);
        static::assertSame('object|string', (string) $concrete->getType());
    }

    public function testLockingIsACapabilityOfItsOwn(): void
    {
        $lockable = new ReflectionClass(LockableContainerInterface::class);

        static::assertTrue($lockable->isSubclassOf(ContainerInterface::class));
        static::assertSame('void', (string) $lockable->getMethod('lock')->getReturnType());
        static::assertFalse(new ReflectionClass(ContainerInterface::class)->hasMethod('lock'));
    }

    public function testTheCompilerMapIsAnInternalCapability(): void
    {
        $compilable = new ReflectionClass(CompilableContainerInterface::class);

        static::assertTrue($compilable->isSubclassOf(ContainerInterface::class));
        static::assertSame('array', (string) $compilable->getMethod('classDefinitions')->getReturnType());
        static::assertStringContainsString('@internal', (string) $compilable->getDocComment());
    }

    public function testTheCompiledArtefactMarkerIsInternal(): void
    {
        $compiled = new ReflectionClass(CompiledContainerInterface::class);

        static::assertTrue($compiled->isSubclassOf(ContainerInterface::class));
        static::assertStringContainsString('@internal', (string) $compiled->getDocComment());
    }

    public function testOneCatchOnTheContainerFailureTakesANotFound(): void
    {
        $caught = null;

        try {
            throw new class('No entry for "app.mailer".') extends RuntimeException implements
                NotFoundExceptionInterface {};
        } catch (ContainerExceptionInterface $exception) {
            $caught = $exception;
        }

        static::assertInstanceOf(NotFoundExceptionInterface::class, $caught);
        static::assertSame('No entry for "app.mailer".', $caught->getMessage());
    }

    public function testContainerFailuresSitUnderPsr11AndTheWaffleRoot(): void
    {
        $container = new ReflectionClass(ContainerExceptionInterface::class);
        $notFound = new ReflectionClass(NotFoundExceptionInterface::class);

        static::assertTrue($container->isSubclassOf(PsrContainerExceptionInterface::class));
        static::assertTrue($container->isSubclassOf(WaffleExceptionInterface::class));
        static::assertTrue($container->isSubclassOf(Throwable::class));
        static::assertTrue($notFound->isSubclassOf(ContainerExceptionInterface::class));
        static::assertTrue($notFound->isSubclassOf(PsrNotFoundExceptionInterface::class));
        static::assertTrue($notFound->isSubclassOf(WaffleExceptionInterface::class));
    }
}
