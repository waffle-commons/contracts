<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Auth\WebAuthn;

/**
 * Optional, atomic sign-counter update for a credential repository (AUTH-01,
 * clone detection).
 *
 * {@see CredentialRepositoryInterface::updateSignCount()} is a plain write, so
 * two concurrent assertions from an authenticator and its clone, both verified
 * against the same stored counter, could both pass. A repository that also
 * implements this interface lets the WebAuthn authenticator, which detects it on
 * the injected repository, advance the counter with a compare-and-set instead
 * and reject the assertion that loses the race.
 */
interface SignCountCompareAndSetInterface
{
    /**
     * Atomically replace the stored counter of `$credentialId` with `$signCount`
     * if, and only if, it still equals `$expectedSignCount` (a single
     * `UPDATE … WHERE sign_count = :expected`, a Redis `WATCH`/Lua script, …).
     *
     * `$expectedSignCount` is the counter read before the assertion was
     * verified, and `$signCount` the counter the verifier returned. The counter
     * only moves forward, as with {@see CredentialRepositoryInterface::updateSignCount()}:
     * a `$signCount` lower than or equal to `$expectedSignCount` is refused,
     * except 0 over a stored 0 (an authenticator without a counter). Nothing is
     * written when the call returns false.
     *
     * @return bool True when the counter was replaced; false when it had changed
     *              meanwhile, the credential is unknown, or `$signCount` does not
     *              advance it.
     */
    public function compareAndSetSignCount(string $credentialId, int $expectedSignCount, int $signCount): bool;
}
