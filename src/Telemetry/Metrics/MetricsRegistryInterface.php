<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Telemetry\Metrics;

/**
 * Records worker metrics. To honour the FrankenPHP statelessness mandate,
 * implementations MUST keep cumulative state OUT of the resident worker heap
 * (e.g. in APCu shared memory); the default {@see NullMetricsRegistry} records
 * nothing. The framework core depends only on this contract.
 *
 * Names follow the Prometheus data model: a metric name matches
 * `[a-zA-Z_:][a-zA-Z0-9_:]*` and a label name `[a-zA-Z_][a-zA-Z0-9_]*`; an
 * implementation may encode other names. Label values come from a bounded set
 * (a route, a status class), never from unbounded input such as an id.
 *
 * None of the three methods throws: metrics never fail the caller.
 */
interface MetricsRegistryInterface
{
    /**
     * Add $value (default 1) to a monotonic counter. $value is zero or positive.
     *
     * @param array<string, string> $labels
     */
    public function increment(string $name, float $value = 1.0, array $labels = []): void;

    /**
     * Record one observation of a distribution (e.g. a request duration in
     * seconds), exported at least as the `<name>_sum` and `<name>_count`
     * counters.
     *
     * @param array<string, string> $labels
     */
    public function observe(string $name, float $value, array $labels = []): void;

    /**
     * Set a gauge to an absolute point-in-time value, replacing the series'
     * previous value.
     *
     * @param array<string, string> $labels
     */
    public function gauge(string $name, float $value, array $labels = []): void;
}
