<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Telemetry\Metrics\Enum;

/**
 * The Prometheus/OpenMetrics type of a {@see \Waffle\Commons\Contracts\Telemetry\Metrics\MetricSample}.
 *
 * An open enum: a v1.x minor may add a case (a bucketed histogram, for one, would come back with a sample shape that
 * carries its buckets). Code that matches on it keeps a default arm, and skips or rejects a type it does not support.
 */
enum MetricType: string
{
    /** Monotonic cumulative total (e.g. requests served). */
    case Counter = 'counter';
    /** Point-in-time value that can rise and fall (e.g. memory bytes). */
    case Gauge = 'gauge';
}
