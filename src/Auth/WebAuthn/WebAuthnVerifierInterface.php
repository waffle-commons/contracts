<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Auth\WebAuthn;

use Waffle\Commons\Contracts\Auth\WebAuthn\Exception\InvalidWebAuthnAssertionExceptionInterface;
use Waffle\Commons\Contracts\Auth\WebAuthn\Exception\InvalidWebAuthnRegistrationExceptionInterface;
use Waffle\Commons\Contracts\Auth\WebAuthn\Exception\WebAuthnExceptionInterface;

/**
 * The cryptographic core of WebAuthn (AUTH-01), wrapping a WebAuthn L3
 * relying-party implementation so the framework never hand-rolls CBOR/COSE/
 * attestation parsing.
 *
 * Implementations are stateless: every call is driven by its arguments and the
 * relying-party configuration injected at construction. Challenge persistence
 * and credential storage live OUTSIDE this contract (in the app's
 * {@see CredentialRepositoryInterface}, {@see WebAuthnChallengeStoreInterface}
 * and {@see WebAuthnRegistrationStoreInterface}).
 *
 * The WebAuthn Level 3 backup flags are not modelled in v1.0: a
 * {@see RegisteredCredentialInterface} stores no backup eligibility or backup
 * state, so {@see self::verifyAssertion()} skips the "backup eligibility
 * unchanged" check of the assertion ceremony (WebAuthn L3 §7.2).
 */
interface WebAuthnVerifierInterface
{
    /**
     * Build registration (attestation) options for enrolling a new passkey.
     *
     * @param list<RegisteredCredentialInterface> $existing Already-enrolled
     *        credentials to exclude (prevents double-registration).
     *
     * @throws WebAuthnExceptionInterface When the options cannot be built (a
     *         server-side failure; fail-closed).
     */
    public function createRegistrationOptions(
        WebAuthnUserInterface $user,
        array $existing = [],
    ): RegistrationOptionsInterface;

    /**
     * Verify the authenticator's attestation response against the issued options
     * and return the credential to persist.
     *
     * @throws InvalidWebAuthnRegistrationExceptionInterface When attestation
     *         verification fails (bad challenge, origin, signature, or an
     *         unsupported attestation format).
     */
    public function verifyRegistration(
        RegistrationOptionsInterface $options,
        string $clientResponseJson,
    ): RegisteredCredentialInterface;

    /**
     * Build assertion (login) options.
     *
     * @param list<RegisteredCredentialInterface> $allowed Credentials the user
     *        may assert with; empty enables a usernameless/discoverable login.
     *
     * @throws WebAuthnExceptionInterface When the options cannot be built (a
     *         server-side failure; fail-closed).
     */
    public function createAssertionOptions(array $allowed = []): AssertionOptionsInterface;

    /**
     * Verify the authenticator's assertion response against the issued options
     * and the stored credential, returning the new signature counter to persist.
     *
     * An implementation compares the user handle the client asserts with the
     * credential's only once the signature holds. Refused earlier, a wrong handle
     * would tell a registered credential id from an unknown one, which the
     * authenticator verifies against a key nobody uses.
     *
     * @throws InvalidWebAuthnAssertionExceptionInterface When assertion
     *         verification fails (bad challenge, origin, signature, or a
     *         non-monotonic signature counter signalling a cloned authenticator).
     */
    public function verifyAssertion(
        AssertionOptionsInterface $options,
        string $clientResponseJson,
        RegisteredCredentialInterface $credential,
    ): int;
}
