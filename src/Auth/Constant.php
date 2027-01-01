<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Auth;

/**
 * Universal Authentication Bridge constants (RFC-021).
 *
 * These identify the standard transport locations, environment keys, and
 * security defaults used by the Waffle authentication implementations.
 * Concrete components may override most of them via configuration — the
 * cryptographic floors (`MIN_SECRET_BYTES`, `ASSERTION_TTL`) are mandates.
 */
final class Constant
{
    /**
     * HTTP header carrying the HMAC-signed identity assertion for
     * service-to-service identity propagation (RFC-021 §4.3).
     */
    public const string ASSERTION_HEADER = 'X-Wfl-Assert-User';

    /**
     * Environment key of the bridge's root secret, injected through `%env(...)%`
     * config placeholders — never runtime `getenv()`. The templates derive each
     * per-purpose key from it (HKDF-SHA256, with the `*_KEY_INFO` labels below);
     * its strength follows the key-material rule on `MIN_SECRET_BYTES`.
     */
    public const string SECRET_ENV_KEY = 'WAFFLE_AUTH_SECRET';

    /**
     * HKDF-SHA256 info label that derives the assertion key from the root secret
     * `SECRET_ENV_KEY` names, as
     * `hash_hkdf('sha256', $rootSecret, self::MIN_SECRET_BYTES, self::ASSERTION_KEY_INFO)`
     * (no salt, 32 bytes of output). The assertion key signs and verifies the
     * `X-Wfl-Assert-User` assertions and keys their `iph` hash (RFC-021 §4.3): a
     * bridge peer verifies them only when it derives the key the same way.
     */
    public const string ASSERTION_KEY_INFO = 'waffle-commons/auth/assertion/v1';

    /**
     * HKDF-SHA256 info label that derives the HS256 JWT key from the root secret
     * `SECRET_ENV_KEY` names (no salt, 32 bytes of output; RFC-021 §4.4), as
     * `ASSERTION_KEY_INFO` shows.
     */
    public const string JWT_KEY_INFO = 'waffle-commons/auth/jwt-hs256/v1';

    /**
     * HKDF-SHA256 info label that derives the OAuth transaction key from the root
     * secret `SECRET_ENV_KEY` names (no salt, 32 bytes of output), as
     * `ASSERTION_KEY_INFO` shows. The key signs the short-lived OAuth2/OIDC
     * transaction state (`state`, `nonce`, PKCE verifier; RFC-021 §4.5).
     */
    public const string OAUTH_TRANSACTION_KEY_INFO = 'waffle-commons/auth/oauth-transaction/v1';

    /**
     * Strict assertion lifetime in seconds (anti-replay, RFC-021 §4.3).
     * `now − iat` beyond this window rejects with HTTP 403.
     */
    public const int ASSERTION_TTL = 5;

    /**
     * Minimum signing-secret length in bytes of key material. 32 bytes is
     * the HMAC-SHA256 key-size floor (RFC 7518 §3.2); shorter secrets are
     * rejected at construction time (fail-closed boot, RFC-021 §4.2).
     *
     * The floor measures length, not entropy: a 32-character hex string
     * carries 16 bytes of key material, and a repeated human placeholder
     * passes it. Generate the secret from a CSPRNG (e.g. 32 random bytes,
     * base64-encoded) and decode a hex or base64 secret before comparing
     * its length with this floor.
     */
    public const int MIN_SECRET_BYTES = 32;

    /**
     * PSR-7 ServerRequest attribute key under which the verified
     * `UserIdentityInterface` is published by the authentication middleware
     * for downstream consumers (controllers, voters).
     */
    public const string REQUEST_ATTRIBUTE = '_auth_identity';

    /** Conventional header carrying an API key (RFC-021 §4.6). */
    public const string API_KEY_HEADER = 'X-Api-Key';

    /** Standard HTTP authorization header. */
    public const string AUTHORIZATION_HEADER = 'Authorization';

    /**
     * Authorization-header scheme prefix for bearer tokens (RFC 6750): the
     * canonical form for outbound headers. Parsers compare the scheme
     * case-insensitively and accept one or more spaces before the credentials
     * (RFC 9110 §11.1, RFC 6750 §2.1).
     */
    public const string BEARER_PREFIX = 'Bearer ';

    /**
     * Authorization-header scheme prefix for Basic credentials (RFC 7617): the
     * canonical form for outbound headers. Parsers compare the scheme
     * case-insensitively and accept one or more spaces before the credentials
     * (RFC 9110 §11.1, RFC 7617 §2).
     */
    public const string BASIC_PREFIX = 'Basic ';

    /**
     * HTTP header naming the pending WebAuthn login ceremony (AUTH-01): the
     * opaque ceremony id under which the server keeps the assertion options it
     * issued ({@see \Waffle\Commons\Contracts\Auth\WebAuthn\WebAuthnChallengeStoreInterface}).
     * The WebAuthn scheme supports a request that carries it.
     */
    public const string WEBAUTHN_CEREMONY_HEADER = 'X-Wfl-Webauthn-Ceremony';

    /** Assertion payload claim: unique user (subject) identifier. */
    public const string CLAIM_SUBJECT = 'usr';

    /** Assertion payload claim: user email address (valid format). */
    public const string CLAIM_EMAIL = 'eml';

    /** Assertion payload claim: ABAC authorization roles. */
    public const string CLAIM_ROLES = 'rol';

    /** Assertion payload claim: tenant/organisation id (multi-tenant routing). */
    public const string CLAIM_TENANT = 'ten';

    /** Assertion payload claim: generation timestamp (Unix seconds). */
    public const string CLAIM_ISSUED_AT = 'iat';

    /**
     * Assertion payload claim: expiry timestamp (Unix seconds). MUST satisfy
     * `exp ≤ iat + ASSERTION_TTL` — receivers reject wider windows.
     */
    public const string CLAIM_EXPIRES_AT = 'exp';

    /**
     * Assertion payload claim: keyed hash of an address —
     * `hex(HMAC-SHA256(address, assertion key))`. The assertion key is derived
     * from the root secret under `ASSERTION_KEY_INFO`; the address is the one
     * passed to `AssertionSignerInterface::hashClientIp()`, and the verifier
     * recomputes the hash over the peer address it observed (`REMOTE_ADDR`).
     * IP-binding without shipping the raw address (privacy-preserving
     * anti-hijacking).
     */
    public const string CLAIM_IP_HASH = 'iph';

    /** Maximum OAuth transaction lifetime in seconds (10 minutes). */
    public const int OAUTH_TRANSACTION_TTL = 600;
}
