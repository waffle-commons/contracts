<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Auth\WebAuthn\Exception;

/**
 * Raised when a WebAuthn attestation (registration) response fails verification
 * (AUTH-01): wrong challenge or origin, a bad attestation signature, or an
 * unsupported attestation format; also raised when the credential id is already
 * registered. Fail-closed — the credential is never enrolled.
 *
 * Concrete implementations default to HTTP 400.
 */
interface InvalidWebAuthnRegistrationExceptionInterface extends WebAuthnExceptionInterface {}
