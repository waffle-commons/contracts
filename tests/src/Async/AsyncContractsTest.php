<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Async;

use ReflectionMethod;
use Waffle\Commons\Contracts\Async\Exception\AsyncExceptionInterface;
use Waffle\Commons\Contracts\Async\Exception\DeferralBudgetExceededExceptionInterface;
use Waffle\Commons\Contracts\Async\TaskRunnerInterface;
use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;
use Waffle\Commons\Contracts\Service\ResettableInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

/**
 * Pins the Async surface that SPK-01's go keeps for v1 (FRZ-01, D-001 to D-005).
 */
final class AsyncContractsTest extends AbstractTestCase
{
    public function testTheBudgetFailureIsAnAsyncAndAFrameworkFailure(): void
    {
        static::assertTrue(is_subclass_of(
            DeferralBudgetExceededExceptionInterface::class,
            AsyncExceptionInterface::class,
        ));
        static::assertTrue(is_subclass_of(AsyncExceptionInterface::class, WaffleExceptionInterface::class));
    }

    public function testTheBudgetFailureReportsTheBudgetThroughAMethod(): void
    {
        $method = new ReflectionMethod(DeferralBudgetExceededExceptionInterface::class, 'budget');

        static::assertSame([], $method->getParameters());
        static::assertSame('int', $method->getReturnType()?->__toString());
    }

    public function testTheRunnerIsRequestScoped(): void
    {
        static::assertTrue(is_subclass_of(TaskRunnerInterface::class, ResettableInterface::class));
    }
}
