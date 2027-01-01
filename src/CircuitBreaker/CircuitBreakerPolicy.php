<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\CircuitBreaker;

use InvalidArgumentException;

use function sprintf;

/**
 * When a circuit opens and how it recovers ([NET-03], RFC-024 §3.2).
 *
 * Closed → open when, within a window of `$windowSeconds`, at least `$minimumCalls` calls were recorded and
 * `$failureRatePercent` % or more of them failed. Open → half-open after `$coolDownSeconds`. Half-open admits
 * `$halfOpenTrials` trial calls: a success closes the circuit, a failure opens it again.
 *
 * Every value has a floor, and every value but `$minimumCalls` a ceiling: a failure rate of 1 to 100 %, a window
 * of 1 to {@see self::MAX_WINDOW_SECONDS} seconds, a cool-down of 1 to {@see self::MAX_COOL_DOWN_SECONDS} seconds,
 * 1 to {@see self::MAX_HALF_OPEN_TRIALS} trial calls, and at least one call before the circuit can open. A policy
 * outside these bounds cannot be built, so a configuration that asks for one fails at boot.
 */
final class CircuitBreakerPolicy
{
    /** The longest failure window, in seconds: one hour. */
    public const int MAX_WINDOW_SECONDS = 3600;

    /** The longest cool-down of an open circuit, in seconds: one hour. */
    public const int MAX_COOL_DOWN_SECONDS = 3600;

    /** The most trial calls a half-open circuit admits. */
    public const int MAX_HALF_OPEN_TRIALS = 10;

    /**
     * @param int $failureRatePercent The share of failed calls that opens the circuit: 1 to 100 %.
     * @param int $minimumCalls       The calls a window must record before the circuit can open: at least 1.
     * @param int $windowSeconds      The failure window: 1 to {@see self::MAX_WINDOW_SECONDS} seconds.
     * @param int $coolDownSeconds    How long an open circuit refuses calls: 1 to
     *                                {@see self::MAX_COOL_DOWN_SECONDS} seconds.
     * @param int $halfOpenTrials     The trial calls a half-open circuit admits: 1 to
     *                                {@see self::MAX_HALF_OPEN_TRIALS}.
     *
     * @throws InvalidArgumentException When a value is outside its bounds.
     */
    public function __construct(
        public private(set) int $failureRatePercent = 50 {
            set(int $value) {
                if ($value < 1 || $value > 100) {
                    throw new InvalidArgumentException('A failure-rate threshold lies between 1 and 100 %.');
                }

                $this->failureRatePercent = $value;
            }
        },
        public private(set) int $minimumCalls = 10 {
            set(int $value) {
                if ($value < 1) {
                    throw new InvalidArgumentException('A circuit needs at least one call before it can open.');
                }

                $this->minimumCalls = $value;
            }
        },
        public private(set) int $windowSeconds = 60 {
            set(int $value) {
                if ($value < 1 || $value > self::MAX_WINDOW_SECONDS) {
                    throw new InvalidArgumentException(sprintf(
                        'A failure window lasts 1 to %d seconds.',
                        self::MAX_WINDOW_SECONDS,
                    ));
                }

                $this->windowSeconds = $value;
            }
        },
        public private(set) int $coolDownSeconds = 30 {
            set(int $value) {
                if ($value < 1 || $value > self::MAX_COOL_DOWN_SECONDS) {
                    throw new InvalidArgumentException(sprintf(
                        'A cool-down lasts 1 to %d seconds.',
                        self::MAX_COOL_DOWN_SECONDS,
                    ));
                }

                $this->coolDownSeconds = $value;
            }
        },
        public private(set) int $halfOpenTrials = 1 {
            set(int $value) {
                if ($value < 1 || $value > self::MAX_HALF_OPEN_TRIALS) {
                    throw new InvalidArgumentException(sprintf(
                        'A half-open circuit admits 1 to %d trial calls.',
                        self::MAX_HALF_OPEN_TRIALS,
                    ));
                }

                $this->halfOpenTrials = $value;
            }
        },
    ) {}
}
