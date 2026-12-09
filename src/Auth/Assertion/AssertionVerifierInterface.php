<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Auth\Assertion;

use Waffle\Commons\Contracts\Auth\Exception\ClientIpHijackingExceptionInterface;
use Waffle\Commons\Contracts\Auth\Exception\ExpiredAssertionExceptionInterface;
use Waffle\Commons\Contracts\Auth\Exception\InvalidAssertionExceptionInterface;
use Waffle\Commons\Contracts\Auth\Exception\SignatureVerificationExceptionInterface;

/**
 * Verifies received identity assertions of the Gateway Assertion Protocol
 * (RFC-021 §4.3).
 *
 * The MAC and the `iph` hash are keyed with the assertion key (the templates
 * derive it from `WAFFLE_AUTH_SECRET`, label `Constant::ASSERTION_KEY_INFO`).
 * An implementation refuses to construct, with
 * `MissingAuthSecretExceptionInterface`, when the key is missing or weaker than
 * `Constant::MIN_SECRET_BYTES` bytes of key material (hex or base64 decoded
 * first) — fail-closed boot (RFC-021 §4.2).
 *
 * Validation order (every failure throws — never an anonymous downgrade):
 *  1. structural split of `base64url(payload).hex(mac)`;
 *  2. MAC recomputation and comparison via `hash_equals()` ONLY;
 *  3. temporal window: `exp` must be in the future, `iat` must not be in
 *     the future, and `exp − iat` must not exceed
 *     `Constant::ASSERTION_TTL` (anti-replay, anti-window-widening);
 *  4. IP-binding: `hex(HMAC-SHA256(peer address, assertion key))` must equal
 *     the signed `iph` claim (anti-hijacking).
 */
interface AssertionVerifierInterface
{
    /**
     * Verifies a received assertion and returns the asserted claims.
     *
     * @param string $headerValue      The raw `X-Wfl-Assert-User` value.
     * @param string $expectedClientIp The peer address this server observed
     *                                 (`REMOTE_ADDR`), asserted against the
     *                                 signed `iph`.
     *
     * @throws SignatureVerificationExceptionInterface MAC mismatch (HTTP 403).
     * @throws ExpiredAssertionExceptionInterface      When `exp` is not in the
     *                                                 future, or `iat` is in the
     *                                                 future (HTTP 403).
     * @throws ClientIpHijackingExceptionInterface     IP-binding failure (HTTP 403).
     * @throws InvalidAssertionExceptionInterface      For a malformed header,
     *                                                 payload or claims, or an
     *                                                 `exp − iat` wider than
     *                                                 `Constant::ASSERTION_TTL`
     *                                                 (HTTP 403).
     */
    public function verify(
        #[\SensitiveParameter]
        string $headerValue,
        string $expectedClientIp,
    ): UserAssertionInterface;
}
