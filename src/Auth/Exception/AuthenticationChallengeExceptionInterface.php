<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Auth\Exception;

/**
 * A bridge failure that carries the `WWW-Authenticate` challenge of its response
 * (RFC 9110 §11.6.1: a 401 response sends at least one challenge).
 *
 * A scheme's failure implements it next to the marker it already carries, for
 * example {@see AuthenticationExceptionInterface} or
 * {@see InvalidTokenExceptionInterface}. A renderer that turns the failure into
 * an HTTP response copies {@see self::challenge()} into the `WWW-Authenticate`
 * header, and the status stays the exception code.
 *
 * Concrete implementations default to HTTP 401.
 */
interface AuthenticationChallengeExceptionInterface extends AuthExceptionInterface
{
    /**
     * The `WWW-Authenticate` field value: exactly one challenge (RFC 9110 §11.3),
     * either `Bearer` with its optional parameters (RFC 6750 §3), for example
     * `Bearer realm="api", error="invalid_token"`, or `Basic` with its required
     * realm (RFC 7617 §2), for example `Basic realm="api", charset="UTF-8"`.
     *
     * Never empty, and never contains CR or LF, so a renderer copies it into the
     * header as it is.
     */
    public function challenge(): string;
}
