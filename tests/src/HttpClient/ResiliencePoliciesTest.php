<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\HttpClient;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use Waffle\Commons\Contracts\HttpClient\RetryPolicy;
use Waffle\Commons\Contracts\HttpClient\TimeoutPolicy;
use WaffleTests\Commons\Contracts\AbstractTestCase;

#[CoversClass(TimeoutPolicy::class)]
#[CoversClass(RetryPolicy::class)]
final class ResiliencePoliciesTest extends AbstractTestCase
{
    public function testTodaysCeilingsAreTheTimeoutDefaults(): void
    {
        $policy = new TimeoutPolicy();

        static::assertSame(1000, $policy->connectMs);
        static::assertSame(10_000, $policy->totalMs);
        static::assertSame(30_000, new TimeoutPolicy(30_000, 120_000)->connectMs);
    }

    /**
     * @return iterable<string, array{int, int}>
     */
    public static function invalidTimeouts(): iterable
    {
        yield 'no connect timeout' => [0, 1000];
        yield 'a connect timeout above the ceiling' => [30_001, 1000];
        yield 'no total timeout' => [1000, 0];
        yield 'a total timeout above the ceiling' => [1000, 120_001];
    }

    #[DataProvider('invalidTimeouts')]
    public function testNoInfiniteTimeoutCanBeBuilt(int $connectMs, int $totalMs): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TimeoutPolicy($connectMs, $totalMs);
    }

    public function testRetryDefaults(): void
    {
        $policy = new RetryPolicy();

        static::assertSame(3, $policy->maxAttempts);
        static::assertSame(100, $policy->baseDelayMs);
        static::assertSame(2000, $policy->maxDelayMs);
        static::assertSame(15_000, $policy->budgetMs);
        static::assertFalse($policy->retryNonIdempotent);
        static::assertSame([429, 502, 503, 504], RetryPolicy::RETRYABLE_STATUSES);
    }

    public function testRetryCeilings(): void
    {
        static::assertSame(10, RetryPolicy::MAX_ATTEMPTS);
        static::assertSame(60_000, RetryPolicy::MAX_DELAY_MS);
        static::assertSame(120_000, RetryPolicy::MAX_BUDGET_MS);
    }

    public function testAcceptsEveryValueAtItsCeiling(): void
    {
        $policy = new RetryPolicy(
            RetryPolicy::MAX_ATTEMPTS,
            RetryPolicy::MAX_DELAY_MS,
            RetryPolicy::MAX_DELAY_MS,
            RetryPolicy::MAX_BUDGET_MS,
            true,
        );

        static::assertSame(10, $policy->maxAttempts);
        static::assertSame(60_000, $policy->baseDelayMs);
        static::assertSame(60_000, $policy->maxDelayMs);
        static::assertSame(120_000, $policy->budgetMs);
        static::assertTrue($policy->retryNonIdempotent);
    }

    public function testAcceptsABaseDelayEqualToTheCapEqualToTheBudget(): void
    {
        $policy = new RetryPolicy(1, 1, 1, 1);

        static::assertSame(1, $policy->maxAttempts);
        static::assertSame(1, $policy->baseDelayMs);
        static::assertSame(1, $policy->maxDelayMs);
        static::assertSame(1, $policy->budgetMs);
    }

    /**
     * @return iterable<string, array{int, int, int, int, string}>
     */
    public static function invalidRetries(): iterable
    {
        yield 'no attempt' => [0, 100, 2000, 15_000, 'A retry policy allows 1 to 10 attempts.'];
        yield 'too many attempts' => [11, 100, 2000, 15_000, 'A retry policy allows 1 to 10 attempts.'];
        yield 'no base delay' => [3, 0, 2000, 15_000, 'A backoff base delay lies between 1 and 60000 ms.'];
        yield 'a base delay above the ceiling' => [
            3,
            60_001,
            2000,
            15_000,
            'A backoff base delay lies between 1 and 60000 ms.',
        ];
        yield 'no cap' => [3, 100, 0, 15_000, 'A backoff cap lies between 1 and 60000 ms.'];
        yield 'a cap above the ceiling' => [3, 100, 60_001, 120_000, 'A backoff cap lies between 1 and 60000 ms.'];
        yield 'no budget' => [3, 100, 2000, 0, 'A retry budget lies between 1 and 120000 ms.'];
        yield 'a budget above the ceiling' => [3, 100, 2000, 120_001, 'A retry budget lies between 1 and 120000 ms.'];
        yield 'a one-day budget' => [3, 100, 2000, 86_400_000, 'A retry budget lies between 1 and 120000 ms.'];
        yield 'a base delay above the cap' => [
            3,
            2001,
            2000,
            15_000,
            'A backoff base delay must not exceed the backoff cap.',
        ];
        yield 'a cap above the budget' => [3, 100, 2000, 1999, 'A backoff cap must not exceed the retry budget.'];
    }

    #[DataProvider('invalidRetries')]
    public function testRefusesAnUnboundedRetryPolicy(
        int $attempts,
        int $base,
        int $cap,
        int $budget,
        string $reason,
    ): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($reason);

        new RetryPolicy($attempts, $base, $cap, $budget);
    }
}
