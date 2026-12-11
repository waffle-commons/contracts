<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Security\Csrf\Exception;

/**
 * Thrown when the submitted CSRF token is malformed, expired, tampered with,
 * or bound to another id or binding.
 *
 * Maps to HTTP 403 Forbidden when caught by the framework's error renderer.
 */
interface InvalidCsrfTokenExceptionInterface extends CsrfExceptionInterface
{
    /** The CSRF token bucket id that failed validation. */
    public function getTokenId(): string;
}
