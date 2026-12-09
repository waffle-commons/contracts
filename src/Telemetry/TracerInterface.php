<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Telemetry;

use Waffle\Commons\Contracts\Service\ResettableInterface;
use Waffle\Commons\Contracts\Telemetry\Enum\SpanKind;

/**
 * Starts spans and exposes the active context for propagation. The framework
 * core depends ONLY on this contract: the default {@see NullTracer} adds ~zero
 * overhead, and the real OpenTelemetry binding ships in
 * `waffle-commons/telemetry-otel` (the SDK never enters the core perimeter).
 *
 * Worker safety: an implementation whose active context can outlive a request,
 * in its own state or in an SDK's process-wide context storage, MUST also
 * implement {@see ResettableInterface} and clear that context in reset().
 */
interface TracerInterface
{
    /**
     * Start a new span and make it the active one until its end().
     *
     * The caller owns the returned span and MUST end it, in a `finally` block;
     * spans are ended in reverse start order, a child before its parent. When
     * $parent is null the active context is the parent, or the span starts a
     * new root when no span is active; a given $parent (e.g. one extracted from
     * an inbound `traceparent`) continues that trace instead.
     *
     * @param string $name The span name, never empty (e.g. `waffle.routing`).
     */
    public function startSpan(
        string $name,
        SpanKind $kind = SpanKind::Internal,
        ?SpanContextInterface $parent = null,
    ): SpanInterface;

    /** The active span's context, or null when no span is active; never an invalid context. */
    public function currentContext(): ?SpanContextInterface;
}
