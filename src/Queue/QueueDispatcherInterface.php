<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Queue;

use DateTimeImmutable;
use Waffle\Commons\Contracts\Queue\Exception\QueueExceptionInterface;

/**
 * Puts messages on a queue ([QUEUE-01]). Code that starts background work
 * depends on this interface only.
 */
interface QueueDispatcherInterface
{
    /**
     * The queue dispatch() uses when no queue is named. Final: an implementation cannot redefine it, so a worker
     * that reads this queue by default reads the one dispatch() fills.
     */
    final public const string DEFAULT_QUEUE = 'default';

    /**
     * A portable queue name: letters, digits, `.`, `_` and `-`, at most 200 characters. Every driver accepts
     * such a name, and a driver may reserve a few of its own (the Redis Streams driver reserves `failed`). The
     * name has no `:`, so a key-value driver can build its keys from it without collisions. Final: a driver may
     * reserve names, but never change the pattern.
     */
    final public const string QUEUE_NAME_PATTERN = '/^[A-Za-z0-9._-]{1,200}$/D';

    /**
     * Queues a message and returns its envelope.
     *
     * The dispatcher assigns the id and records the current trace context. The
     * message is available at once, or from `$availableAt` for delayed work.
     *
     * @throws QueueExceptionInterface When `$queue` does not match {@see self::QUEUE_NAME_PATTERN} (the empty name
     *                                 included) or is a name the driver reserves, when the message cannot be
     *                                 encoded within the consumer's limits, or when the queue cannot take it.
     */
    public function dispatch(
        MessageInterface $message,
        string $queue = self::DEFAULT_QUEUE,
        ?DateTimeImmutable $availableAt = null,
    ): Envelope;
}
