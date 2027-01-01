<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\HttpClient;

use InvalidArgumentException;

use function sprintf;

/**
 * Bounded retries for outbound calls ([NET-02], RFC-024 §3.1).
 *
 * A transport failure or a `429`/`502`/`503`/`504` is retried with exponential backoff and full jitter, up
 * to `$maxAttempts` attempts in all, and no wait starts once `$budgetMs` would be exceeded. Only idempotent
 * methods (RFC 9110: GET, HEAD, OPTIONS, PUT, DELETE) are retried unless `$retryNonIdempotent` is set. A
 * `Retry-After` may exceed `$maxDelayMs` when it fits the remaining budget (RFC-024 §5.4).
 *
 * Every value is bounded on both sides: 1 to {@see self::MAX_ATTEMPTS} attempts, a backoff base delay and a
 * backoff cap of 1 to {@see self::MAX_DELAY_MS} ms, a budget of 1 to {@see self::MAX_BUDGET_MS} ms, and base
 * delay ≤ cap ≤ budget. A policy outside these bounds cannot be built, so a configuration that asks for one
 * fails at boot.
 */
final class RetryPolicy
{
    /** The most attempts a policy allows, the first one included. */
    public const int MAX_ATTEMPTS = 10;

    /** The longest backoff base delay or backoff cap, in milliseconds: one minute. */
    public const int MAX_DELAY_MS = 60_000;

    /** The longest retry budget, in milliseconds: two minutes, the longest total timeout of one transfer. */
    public const int MAX_BUDGET_MS = 120_000;

    /** @var list<int> */
    public const array RETRYABLE_STATUSES = [429, 502, 503, 504];

    /**
     * @param int  $maxAttempts        Attempts in all, the first one included: 1 to {@see self::MAX_ATTEMPTS}.
     * @param int  $baseDelayMs        The first backoff delay: 1 to {@see self::MAX_DELAY_MS} ms, at most the cap.
     * @param int  $maxDelayMs         The backoff cap: 1 to {@see self::MAX_DELAY_MS} ms, at most the budget.
     * @param int  $budgetMs           The time the retries may take in all: 1 to {@see self::MAX_BUDGET_MS} ms.
     * @param bool $retryNonIdempotent Whether a request whose method is not idempotent (POST, PATCH) is retried.
     *
     * @throws InvalidArgumentException When a value is outside its bounds, or the base delay exceeds the cap, or
     *                                  the cap exceeds the budget.
     */
    public function __construct(
        public private(set) int $maxAttempts = 3 {
            set(int $value) {
                if ($value < 1 || $value > self::MAX_ATTEMPTS) {
                    throw new InvalidArgumentException(sprintf(
                        'A retry policy allows 1 to %d attempts.',
                        self::MAX_ATTEMPTS,
                    ));
                }

                $this->maxAttempts = $value;
            }
        },
        public private(set) int $baseDelayMs = 100 {
            set(int $value) {
                if ($value < 1 || $value > self::MAX_DELAY_MS) {
                    throw new InvalidArgumentException(sprintf(
                        'A backoff base delay lies between 1 and %d ms.',
                        self::MAX_DELAY_MS,
                    ));
                }

                $this->baseDelayMs = $value;
            }
        },
        public private(set) int $maxDelayMs = 2000 {
            set(int $value) {
                if ($value < 1 || $value > self::MAX_DELAY_MS) {
                    throw new InvalidArgumentException(sprintf(
                        'A backoff cap lies between 1 and %d ms.',
                        self::MAX_DELAY_MS,
                    ));
                }

                $this->maxDelayMs = $value;
            }
        },
        public private(set) int $budgetMs = 15_000 {
            set(int $value) {
                if ($value < 1 || $value > self::MAX_BUDGET_MS) {
                    throw new InvalidArgumentException(sprintf(
                        'A retry budget lies between 1 and %d ms.',
                        self::MAX_BUDGET_MS,
                    ));
                }

                $this->budgetMs = $value;
            }
        },
        public private(set) bool $retryNonIdempotent = false,
    ) {
        if ($this->baseDelayMs > $this->maxDelayMs) {
            throw new InvalidArgumentException('A backoff base delay must not exceed the backoff cap.');
        }

        if ($this->maxDelayMs > $this->budgetMs) {
            throw new InvalidArgumentException('A backoff cap must not exceed the retry budget.');
        }
    }
}
