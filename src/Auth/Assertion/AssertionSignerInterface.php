<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Auth\Assertion;

/**
 * Signs identity assertions for the Gateway Assertion Protocol
 * (RFC-021 §4.3).
 *
 * Wire format: `base64url(canonical JSON payload) . hex(HMAC-SHA256)`,
 * where the MAC is computed over the *encoded* payload with the assertion key
 * (the templates derive it from `WAFFLE_AUTH_SECRET`, label
 * `Constant::ASSERTION_KEY_INFO`).
 *
 * Mandates:
 *  - an implementation refuses to construct, with
 *    `MissingAuthSecretExceptionInterface`, when the key is missing or weaker
 *    than `Constant::MIN_SECRET_BYTES` bytes of key material (hex or base64
 *    decoded first) — fail-closed boot (RFC-021 §4.2);
 *  - the key parameter is `#[\SensitiveParameter]`.
 */
interface AssertionSignerInterface
{
    /**
     * Serializes and signs the assertion into the `X-Wfl-Assert-User`
     * header wire format.
     */
    public function sign(UserAssertionInterface $assertion): string;

    /**
     * Computes the keyed IP-binding hash (`iph` claim):
     * `hex(HMAC-SHA256($clientIp, assertion key))`. Pass the address the
     * receiving server will observe as its peer (`REMOTE_ADDR`): the verifier
     * recomputes the hash over that peer address. Exposed so credential
     * providers can build assertion payloads without ever holding the key.
     */
    public function hashClientIp(string $clientIp): string;
}
