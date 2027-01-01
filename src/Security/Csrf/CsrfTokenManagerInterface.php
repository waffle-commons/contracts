<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Security\Csrf;

use InvalidArgumentException;

/**
 * Issues and validates CSRF tokens without server-side state (SEC-01).
 *
 * A token is bound to the pair (id, binding) it was issued for, and validates only against that pair:
 *   - the id is the logical token bucket (e.g. "form:login"): a token issued for one form cannot be replayed against
 *     another;
 *   - the binding names the principal the token belongs to: `auth:<subject>` when the request carries an
 *     authenticated identity (the subject of the {@see \Waffle\Commons\Contracts\Auth\UserIdentityInterface}
 *     published on the {@see \Waffle\Commons\Contracts\Auth\Constant::REQUEST_ATTRIBUTE} request attribute), else
 *     `anon:<session id>`, the anonymous session id published on the {@see Constant::SESSION_REQUEST_ATTRIBUTE}
 *     request attribute (the {@see Constant::SESSION_COOKIE_NAME} cookie). A token issued while anonymous stops
 *     validating once the session authenticates. Issue a token with the binding the validating middleware derives
 *     from the same request, or the middleware refuses it.
 *
 * Implementations are stateless across requests (FrankenPHP worker mode): nothing is stored server-side, the token
 * carries what validate() needs, and it cannot be forged without the implementation's signing secret. An issued token
 * stays valid until it expires; rotating the secret invalidates every outstanding token.
 */
interface CsrfTokenManagerInterface
{
    /**
     * Issues a fresh token bound to $id and $binding. Nothing is stored.
     *
     * @param string   $id         The logical token bucket, e.g. "form:login".
     * @param string   $binding    The principal the token is bound to, `auth:<subject>` or `anon:<session id>` (see
     *                             the interface docblock). It must not be empty.
     * @param int|null $ttlSeconds The token's lifetime: null for the implementation's default, 0 for a token that
     *                             never expires, or a positive number of seconds.
     *
     * @throws InvalidArgumentException When $binding is empty, or $ttlSeconds is negative.
     */
    public function issue(string $id, string $binding, ?int $ttlSeconds = null): CsrfTokenInterface;

    /**
     * Whether $candidate is a well-formed, unexpired, untampered token issued for $id and $binding.
     *
     * The comparison runs in constant time. validate() never throws: a malformed or wrongly sized value, an expired
     * token, another id or binding, an empty binding and a bad signature all return false.
     *
     * @param string $id        The logical token bucket the request requires.
     * @param string $binding   The binding derived from the request (see the interface docblock).
     * @param string $candidate The token value the client sent.
     */
    public function validate(string $id, string $binding, string $candidate): bool;

    /**
     * Issues a new token for $id and $binding with the implementation's default TTL, exactly as issue() does. Earlier
     * tokens stay valid until they expire.
     *
     * @param string $id      The logical token bucket.
     * @param string $binding The principal the token is bound to (see issue()). It must not be empty.
     *
     * @throws InvalidArgumentException When $binding is empty.
     *
     * @deprecated since 0.1.0-beta8: it is issue() with the default TTL; use issue(); removed in 1.0.0-RC1.
     */
    public function refresh(string $id, string $binding): CsrfTokenInterface;

    /**
     * Does nothing: a stateless token cannot be revoked one by one, and this method takes no binding.
     *
     * @deprecated since 0.1.0-beta8: a stateless token cannot be revoked one by one; use a rotation of the
     *             signing secret, which invalidates every token; removed in 1.0.0-RC1.
     */
    public function revoke(string $id): void;

    /**
     * Always false: a stateless implementation keeps no inventory of the tokens it issued.
     *
     * @deprecated since 0.1.0-beta8: a stateless implementation keeps no inventory of its tokens; use issue();
     *             removed in 1.0.0-RC1.
     */
    public function hasValid(string $id): bool;
}
