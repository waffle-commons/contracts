<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Telemetry\Metrics;

/**
 * Live utilisation of a connection pool, sampled for the `/waffle-metrics`
 * endpoint by the pool-utilisation collector.
 *
 * No pool shipped in 0.1.0-beta8 implements it yet, so the collector reports
 * zeros until an application binds one; a pool may implement it in a later
 * minor without breaking anything.
 *
 * Each method returns the pool's live count when called, a snapshot that never
 * breaks the invariant activeLeases() + idleConnections() <= capacity().
 */
interface PoolStatsInterface
{
    /** Connections currently leased to in-flight requests. */
    public function activeLeases(): int;

    /** Connections sitting idle in the pool, ready to lease. */
    public function idleConnections(): int;

    /** The pool's maximum capacity. */
    public function capacity(): int;
}
