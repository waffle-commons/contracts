<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\CircuitBreaker;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionClass;
use Waffle\Commons\Contracts\CircuitBreaker\CircuitBreakerPolicy;
use Waffle\Commons\Contracts\CircuitBreaker\CircuitDecision;
use Waffle\Commons\Contracts\CircuitBreaker\Enum\CircuitState;
use Waffle\Commons\Contracts\CircuitBreaker\Event\CircuitStateChanged;
use Waffle\Commons\Contracts\CircuitBreaker\Exception\CircuitOpenExceptionInterface;
use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

#[CoversClass(CircuitBreakerPolicy::class)]
#[CoversClass(CircuitDecision::class)]
#[CoversClass(CircuitStateChanged::class)]
final class CircuitBreakerContractsTest extends AbstractTestCase
{
    public function testPolicyDefaults(): void
    {
        $policy = new CircuitBreakerPolicy();

        static::assertSame(50, $policy->failureRatePercent);
        static::assertSame(10, $policy->minimumCalls);
        static::assertSame(60, $policy->windowSeconds);
        static::assertSame(30, $policy->coolDownSeconds);
        static::assertSame(1, $policy->halfOpenTrials);
    }

    public function testTheCeilingsArePublic(): void
    {
        static::assertSame(3600, CircuitBreakerPolicy::MAX_WINDOW_SECONDS);
        static::assertSame(3600, CircuitBreakerPolicy::MAX_COOL_DOWN_SECONDS);
        static::assertSame(10, CircuitBreakerPolicy::MAX_HALF_OPEN_TRIALS);
    }

    public function testAPolicyMayReachEveryCeilingAndAnyMinimumCallCount(): void
    {
        $policy = new CircuitBreakerPolicy(
            100,
            PHP_INT_MAX,
            CircuitBreakerPolicy::MAX_WINDOW_SECONDS,
            CircuitBreakerPolicy::MAX_COOL_DOWN_SECONDS,
            CircuitBreakerPolicy::MAX_HALF_OPEN_TRIALS,
        );

        static::assertSame(100, $policy->failureRatePercent);
        static::assertSame(PHP_INT_MAX, $policy->minimumCalls);
        static::assertSame(3600, $policy->windowSeconds);
        static::assertSame(3600, $policy->coolDownSeconds);
        static::assertSame(10, $policy->halfOpenTrials);
    }

    /**
     * @return iterable<string, array{int, int, int, int, int, string}>
     */
    public static function invalidPolicies(): iterable
    {
        yield 'a zero threshold' => [0, 10, 60, 30, 1, 'A failure-rate threshold lies between 1 and 100 %.'];
        yield 'a threshold above 100 %' => [101, 10, 60, 30, 1, 'A failure-rate threshold lies between 1 and 100 %.'];
        yield 'no minimum call' => [50, 0, 60, 30, 1, 'A circuit needs at least one call before it can open.'];
        yield 'no window' => [50, 10, 0, 30, 1, 'A failure window lasts 1 to 3600 seconds.'];
        yield 'a window above an hour' => [
            50,
            10,
            CircuitBreakerPolicy::MAX_WINDOW_SECONDS + 1,
            30,
            1,
            'A failure window lasts 1 to 3600 seconds.',
        ];
        yield 'no cool-down' => [50, 10, 60, 0, 1, 'A cool-down lasts 1 to 3600 seconds.'];
        yield 'a cool-down above an hour' => [
            50,
            10,
            60,
            CircuitBreakerPolicy::MAX_COOL_DOWN_SECONDS + 1,
            1,
            'A cool-down lasts 1 to 3600 seconds.',
        ];
        yield 'no trial call' => [50, 10, 60, 30, 0, 'A half-open circuit admits 1 to 10 trial calls.'];
        yield 'more trial calls than the ceiling' => [
            50,
            10,
            60,
            30,
            CircuitBreakerPolicy::MAX_HALF_OPEN_TRIALS + 1,
            'A half-open circuit admits 1 to 10 trial calls.',
        ];
    }

    #[DataProvider('invalidPolicies')]
    public function testRefusesAnUnusablePolicy(
        int $rate,
        int $minimum,
        int $window,
        int $coolDown,
        int $trials,
        string $message,
    ): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($message);

        new CircuitBreakerPolicy($rate, $minimum, $window, $coolDown, $trials);
    }

    public function testADecisionSaysWhetherItMovedTheCircuit(): void
    {
        static::assertFalse(new CircuitDecision(true, CircuitState::Closed)->isTransition());
        static::assertFalse(new CircuitDecision(true, CircuitState::Closed, CircuitState::Closed)->isTransition());
        static::assertTrue(new CircuitDecision(false, CircuitState::Open, CircuitState::Closed)->isTransition());
    }

    public function testTheEventCarriesTheCircuitAndBothStates(): void
    {
        $event = new CircuitStateChanged('https://api.example.com:443', CircuitState::Closed, CircuitState::Open);

        static::assertSame('https://api.example.com:443', $event->circuit);
        static::assertSame(CircuitState::Closed, $event->from);
        static::assertSame('open', $event->to->value);
    }

    public function testAnOpenCircuitRefusalDescendsFromTheExceptionRoot(): void
    {
        $marker = new ReflectionClass(CircuitOpenExceptionInterface::class);

        static::assertTrue($marker->isSubclassOf(WaffleExceptionInterface::class));
    }
}
