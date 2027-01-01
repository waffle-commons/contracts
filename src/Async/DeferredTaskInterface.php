<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Async;

/**
 * A unit of work deferred to finish-request time (ASYNC-01).
 *
 * Deferred tasks run AFTER the response has been flushed to the client and
 * BEFORE the worker accepts its next request — short post-response work (mail
 * delivery, webhook fan-out, audit log writes) lifted out of the user-perceived
 * latency path. A task MUST be self-contained and bounded; long-running work
 * belongs in a real queue/broker, not the deferral budget.
 */
interface DeferredTaskInterface
{
    /**
     * Execute the deferred work, synchronously and to completion.
     *
     * A throw is caught and logged by the runner and never stops the other tasks
     * of the request. The runner is cooperative, not preemptive: there is no
     * timeout, so heavy or long work belongs in a real queue, bounded by the
     * per-request deferral budget.
     *
     * A task does not call `Fiber::suspend()`, so a runner may run it without a
     * Fiber. The containment is the runner's catch, not an isolation boundary: a
     * task shares the worker's heap, globals and object graph.
     *
     * @throws \Throwable When the work fails; the runner catches and logs it.
     */
    public function run(): void;

    /**
     * Short, stable label used in logs and telemetry for this task.
     *
     * Should not throw: a runner labels a task whose name() throws by its class,
     * and that failure never escapes the runner.
     */
    public function name(): string;
}
