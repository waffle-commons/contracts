<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Auth\WebAuthn;

use Waffle\Commons\Contracts\Auth\WebAuthn\Exception\InvalidWebAuthnAssertionExceptionInterface;
use Waffle\Commons\Contracts\Auth\WebAuthn\Exception\InvalidWebAuthnRegistrationExceptionInterface;

/**
 * Persistence boundary for enrolled passkeys (AUTH-01).
 *
 * This is the ONLY stateful part of the WebAuthn surface and it lives in the
 * application's storage (a database, Redis, …), never in worker memory — the
 * authenticator and verifier stay stateless across requests. Implementations are
 * provided by the integrating app and injected into the ceremony/authenticator.
 */
interface CredentialRepositoryInterface
{
    /**
     * Locate a stored credential by its (base64url) credential id, or null when
     * unknown.
     */
    public function findByCredentialId(string $credentialId): ?RegisteredCredentialInterface;

    /**
     * All credentials enrolled for the given user handle, in enrolment order.
     *
     * @return list<RegisteredCredentialInterface>
     */
    public function findByUserHandle(string $userHandle): array;

    /**
     * Persist a freshly registered credential.
     *
     * @throws InvalidWebAuthnRegistrationExceptionInterface When the credential
     *         id is already registered (to any user); the stored credential is
     *         left unchanged.
     */
    public function save(RegisteredCredentialInterface $credential): void;

    /**
     * Advance the stored signature counter after a verified assertion (clone
     * detection); a no-op for an unknown credential id.
     *
     * The counter only moves forward: an implementation must never store a
     * `$signCount` lower than or equal to the value already stored, with one
     * exception. An authenticator without a counter reports 0 on every
     * assertion; while the stored value is also 0 the verifier skips the
     * monotonic check and passes 0 here, which leaves the stored 0 in place.
     * A 0 over a non-zero stored value is never valid.
     *
     * A read-then-write cannot hold that rule when two assertions for the same
     * credential run concurrently (a cloned authenticator): the write needs an
     * atomic compare-and-set against the value the verifier read. A repository
     * that can offer one should also implement
     * {@see SignCountCompareAndSetInterface}, which the WebAuthn authenticator
     * detects and uses instead of this method, rejecting the assertion that
     * loses the race.
     *
     * @throws InvalidWebAuthnAssertionExceptionInterface When `$signCount` does
     *         not advance the stored count (the 0 over a stored 0 above
     *         excepted).
     */
    public function updateSignCount(string $credentialId, int $signCount): void;
}
