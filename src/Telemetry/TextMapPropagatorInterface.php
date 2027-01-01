<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Telemetry;

/**
 * Injects and extracts W3C Trace Context across a string-map carrier (typically
 * HTTP headers), so a trace continues across service boundaries. The HTTP client
 * injects on outbound calls; an inbound middleware extracts to parent the request
 * root span. The concrete W3C propagator ships with `waffle-commons/telemetry-otel`.
 *
 * Carrier keys are lowercase field names (`traceparent`, `tracestate`). A
 * multi-valued header is passed as one comma-joined string, as PSR-7
 * `getHeaderLine()` returns it.
 */
interface TextMapPropagatorInterface
{
    /**
     * Write the propagation entries (`traceparent`, and `tracestate` when present)
     * for $context into $carrier. Writes nothing for an invalid context, and only
     * adds or overwrites its own fields: every other entry is left as it is.
     *
     * @param array<string, string> $carrier
     * @param-out array<string, string> $carrier
     */
    public function inject(SpanContextInterface $context, array &$carrier): void;

    /**
     * Read the parent span context from $carrier. Never throws: an absent,
     * malformed or invalid `traceparent` yields null.
     *
     * @param array<string, string> $carrier
     */
    public function extract(array $carrier): ?SpanContextInterface;
}
