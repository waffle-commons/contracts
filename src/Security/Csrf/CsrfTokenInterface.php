<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Security\Csrf;

use DateTimeImmutable;

/**
 * One issued CSRF token: the immutable value object {@see CsrfTokenManagerInterface::issue()} returns.
 *
 * The value is opaque to everything but the manager: only {@see CsrfTokenManagerInterface::validate()} can check it.
 * Implementations are pure data holders: no method has a side effect or throws.
 */
interface CsrfTokenInterface
{
    /**
     * The logical token id (bucket) the token was issued for, e.g. "form:login" or "api:account-deletion". A token
     * validates only against its own id, so distinct ids keep the tokens of different forms apart.
     */
    public function getId(): string;

    /** The opaque base64url value sent to the client, in a header, a form field or a cookie. */
    public function getValue(): string;

    /** When the token was issued. */
    public function getIssuedAt(): DateTimeImmutable;

    /** When the token expires, or null for a token that never expires (issued with a TTL of 0). */
    public function getExpiresAt(): ?DateTimeImmutable;

    /**
     * Whether the token has expired at $now: true when {@see self::getExpiresAt()} is not null and is at or before
     * $now. A token that never expires is never expired.
     *
     * The time is required: the caller passes its clock's now() (a PSR-20 ClockInterface), so the value object never
     * reads the system clock.
     *
     * @param DateTimeImmutable $now The reference time, from the caller's clock.
     */
    public function isExpired(DateTimeImmutable $now): bool;
}
