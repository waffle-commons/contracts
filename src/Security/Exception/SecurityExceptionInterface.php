<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Security\Exception;

use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;

/**
 * The security denial family: an access decision that refuses the request (403), and a security configuration or
 * audit failure (500). CSRF failures belong to it through
 * {@see \Waffle\Commons\Contracts\Security\Csrf\Exception\CsrfExceptionInterface}.
 *
 * Catch this interface, never one of the security component's concrete exception classes.
 */
interface SecurityExceptionInterface extends WaffleExceptionInterface
{
    /**
     * The exception's message and code as an array.
     *
     * @return array{message: string, code: int}
     *
     * @deprecated since 0.1.0-beta8: it copies what the Throwable API already gives; use getMessage() and
     *             getCode(); removed in 1.0.0-RC1.
     */
    public function serialize(): array;
}
