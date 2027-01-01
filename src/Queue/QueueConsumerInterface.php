<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Queue;

use DateTimeImmutable;
use Waffle\Commons\Contracts\Queue\Exception\QueueExceptionInterface;

/**
 * Takes messages off a queue for a worker ([QUEUE-01]).
 *
 * A received message is in flight until the worker settles it: `acknowledge()`
 * when it was handled, `release()` to deliver it again later. A delivery that is
 * never settled (the worker crashed) is delivered again, to this worker or
 * another, once the transport reclaims it: no message is lost.
 *
 * Delivery is therefore at least once. A worker that holds a delivery past the claim idle time may find it
 * reclaimed and settled by another worker: its own settle then returns false and changes nothing.
 */
interface QueueConsumerInterface
{
    /**
     * The next message available on `$queue`, waiting up to `$timeoutMs`
     * milliseconds (0: do not wait). A negative timeout behaves as 0.
     *
     * The envelope carries the receipt of this delivery.
     *
     * @return Envelope|null Null when no message became available, or when the entry it took could not be read
     *                       and was set aside: call again.
     *
     * @throws QueueExceptionInterface When `$queue` does not match
     *                                 {@see QueueDispatcherInterface::QUEUE_NAME_PATTERN} or is a name the driver
     *                                 reserves, or when the queue cannot be read.
     */
    public function receive(string $queue, int $timeoutMs = 0): ?Envelope;

    /**
     * Settles a delivery that was handled: the message is never delivered again.
     *
     * @param Envelope $envelope An envelope receive() returned: it carries the receipt of its delivery.
     *
     * @return bool True when this call settled the delivery; false when its receipt is not, or no longer, in
     *              flight (another worker reclaimed it after the claim idle time and settled it): nothing changed.
     *
     * @throws QueueExceptionInterface When the envelope carries no receipt, names a queue that is not portable, or
     *                                 the queue cannot record it.
     */
    public function acknowledge(Envelope $envelope): bool;

    /**
     * Settles a delivery that failed: the message comes back, as
     * `$envelope->withNextAttempt($availableAt)`, for another delivery from
     * `$availableAt`.
     *
     * @param Envelope $envelope An envelope receive() returned: it carries the receipt of its delivery.
     *
     * @return bool True when the delivery was settled and its next attempt,
     *              `$envelope->withNextAttempt($availableAt)`, queued; false when its receipt is not, or no
     *              longer, in flight: nothing queued.
     *
     * @throws QueueExceptionInterface When the envelope carries no receipt, names a queue that is not portable,
     *                                 cannot be encoded, or the queue cannot take it back.
     */
    public function release(Envelope $envelope, DateTimeImmutable $availableAt): bool;
}
