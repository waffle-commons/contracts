<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Auth\Exception;

use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;

/**
 * Marker for any failure raised by the Universal Authentication Bridge
 * (RFC-021).
 *
 * Concrete implementations carry an HTTP status as their exception code, so
 * the error-handler's `getCode()` heuristic renders them without
 * bridge-specific wiring. The defaults, each stated on its own marker:
 *  - 401 for rejected credentials: {@see AuthenticationExceptionInterface},
 *    {@see InvalidTokenExceptionInterface} and
 *    {@see \Waffle\Commons\Contracts\Auth\WebAuthn\Exception\InvalidWebAuthnAssertionExceptionInterface};
 *  - 403 for assertion and IP-binding denials
 *    ({@see InvalidAssertionExceptionInterface} and its sub-markers), and for
 *    a rejected OAuth transaction ({@see OauthExceptionInterface});
 *  - 502 for an OAuth provider that is unreachable or answers out of
 *    contract ({@see OauthExceptionInterface});
 *  - 400 for a failed WebAuthn registration
 *    ({@see \Waffle\Commons\Contracts\Auth\WebAuthn\Exception\InvalidWebAuthnRegistrationExceptionInterface});
 *  - 500 for a fail-closed boot ({@see MissingAuthSecretExceptionInterface})
 *    and for any other WebAuthn failure
 *    ({@see \Waffle\Commons\Contracts\Auth\WebAuthn\Exception\WebAuthnExceptionInterface}).
 *
 * A failure that also implements {@see AuthenticationChallengeExceptionInterface}
 * carries the `WWW-Authenticate` challenge of its response.
 */
interface AuthExceptionInterface extends WaffleExceptionInterface {}
