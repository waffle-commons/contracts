<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Health;

/**
 * A dependency probe behind the readiness endpoint ([OPS-01], RFC-023 §3.1).
 *
 * Components ship their own probes (the database and Redis pools, the cache, the queue driver); the
 * application registers them and declares the required ones by name under `waffle.health.required`. The
 * probe middleware runs them on every `/readyz` call and times each one itself, so a probe stays cheap:
 * it leases a pooled connection rather than opening one.
 */
interface HealthCheckInterface
{
    /**
     * Stable identifier, used in the detailed report and in `waffle.health.required`: "db.pool", "redis".
     *
     * Unique among the registered probes: the readiness probe refuses a duplicate. Stable, because
     * `waffle.health.required` and the per-check metric label key on it.
     */
    public function name(): string;

    /**
     * Whether a failure of this probe makes the instance not ready.
     *
     * This is the probe's own default: `waffle.health.required` can add critical probes but never demotes one,
     * and a required name with no registered probe makes the instance not ready.
     */
    public function isCritical(): bool;

    /**
     * Probes the dependency once. PHP cannot interrupt a call that blocks, so a probe is bounded by the timeout
     * of the connection it uses: a read or statement timeout, not only a connect timeout, shorter than the
     * orchestrator's probe timeout. The readiness probe's deadline keeps several slow probes from adding up; a
     * probe that answers after it counts as down.
     *
     * Never throws: a failure is reported as a down result, never raised. A probe that throws anyway counts as
     * down.
     */
    public function check(): HealthResult;
}
