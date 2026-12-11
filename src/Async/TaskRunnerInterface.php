<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Async;

use Waffle\Commons\Contracts\Async\Exception\DeferralBudgetExceededExceptionInterface;
use Waffle\Commons\Contracts\Service\ResettableInterface;

/**
 * Request-scoped runner that collects deferred tasks and flushes them at
 * finish-request time (ASYNC-01).
 *
 * The runner accumulates tasks during the request via {@see self::defer()} under
 * a bounded per-request budget, then a finish-request listener drains them with
 * {@see self::run()} after the response is flushed. As request-scoped state the
 * runner is {@see ResettableInterface}: the kernel calls `reset()` between
 * requests, which empties the pending queue and restarts the budget count, so no
 * deferred work ever bleeds from request N into N+1.
 */
interface TaskRunnerInterface extends ResettableInterface
{
    /**
     * Enqueue a task to run at finish-request time.
     *
     * The deferral budget is a task count: every task accepted since the last
     * `reset()` counts against it, across every drain round of
     * {@see self::run()}, the tasks deferred while run() drains included. A
     * refused task is not queued.
     *
     * @throws DeferralBudgetExceededExceptionInterface When the per-request
     *         deferral budget is exhausted — the signal to move the workload to
     *         a real queue/broker.
     */
    public function defer(DeferredTaskInterface $task): void;

    /**
     * Drain and execute every pending task.
     *
     * A failing task is logged and skipped, so it cannot abort the remaining
     * tasks, and run() does not throw because a task failed. A task deferred
     * while run() drains runs in a later round of the same call, within the same
     * per-request budget. An implementation may bound the rounds and leave what
     * is still pending after the last one to `reset()`, with a warning. The model
     * is cooperative (no preemptive timeout): tasks are expected to run to
     * completion, bounded by the per-request deferral budget rather than a
     * wall-clock limit. The pending queue is emptied as it drains.
     */
    public function run(): void;

    /**
     * Number of tasks currently queued for this request.
     */
    public function pending(): int;
}
