<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Auth\WebAuthn\Exception;

use Waffle\Commons\Contracts\Auth\Exception\AuthExceptionInterface;

/**
 * Marker for every WebAuthn (passkey) failure (AUTH-01).
 *
 * Sits under the Universal Authentication Bridge's exception tree so a
 * `catch (AuthExceptionInterface)` covers passkey failures alongside JWT, HMAC,
 * and OAuth ones.
 *
 * Default statuses: 500 for this base marker (a server-side failure, such as
 * options that cannot be built or stored options that no longer decode), 401
 * for {@see InvalidWebAuthnAssertionExceptionInterface} and 400 for
 * {@see InvalidWebAuthnRegistrationExceptionInterface}.
 */
interface WebAuthnExceptionInterface extends AuthExceptionInterface {}
