<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Queue\Exception;

use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;

/**
 * Any failure of a queue operation, whatever the driver ([QUEUE-01]): a queue name that is not portable or that
 * the driver reserves, an envelope that was never received, a message that cannot be encoded within the
 * consumer's limits, or a broker that is unreachable, refuses a command or returns an unreadable reply. Lets
 * callers catch it without coupling to a driver. It extends the framework's exception root,
 * {@see WaffleExceptionInterface}.
 */
interface QueueExceptionInterface extends WaffleExceptionInterface {}
