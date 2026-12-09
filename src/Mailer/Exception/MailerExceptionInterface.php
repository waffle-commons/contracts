<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Mailer\Exception;

use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;

/**
 * A mail transport failure — the transport refused the email or could not be
 * reached ([QUEUE-03]). It extends the framework's exception root,
 * {@see WaffleExceptionInterface}.
 */
interface MailerExceptionInterface extends WaffleExceptionInterface {}
