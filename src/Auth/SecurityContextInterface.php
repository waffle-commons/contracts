<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Auth;

use Waffle\Commons\Contracts\Service\ResettableInterface;

/**
 * Request-scoped holder of the authenticated identity (RFC-021 §4.1).
 *
 * This is the ONLY mutable service of the authentication layer. To honour the
 * FrankenPHP resident-worker mandate it extends `ResettableInterface`: the
 * kernel/container calls `reset()` between requests, guaranteeing that no
 * identity ever leaks from one request into the next.
 *
 * The context also records an address: `$clientIp` is the peer address the
 * server observed (`REMOTE_ADDR`, from
 * `ServerRequestInterface::getServerParams()`), not the client address
 * {@see \Waffle\Commons\Contracts\Http\ClientIpResolverInterface} resolves. The
 * HMAC assertion scheme folds it into signed payloads for IP-binding
 * (RFC-021 §4.3).
 *
 * Invariants every implementation keeps:
 *  - `isAuthenticated()` is true exactly when `getIdentity()` is non-null;
 *  - `authenticate()` replaces any identity and address already held;
 *  - `reset()` returns the context to the anonymous state (both getters
 *    return null);
 *  - a null-object context may discard the identity and stay anonymous
 *    (fail-closed).
 */
interface SecurityContextInterface extends ResettableInterface
{
    /**
     * Stores the verified identity (and optionally the peer address,
     * `REMOTE_ADDR`) for the remainder of the current request, replacing any
     * identity and address already held.
     */
    public function authenticate(UserIdentityInterface $identity, ?string $clientIp = null): void;

    /** True exactly when a verified identity is held for the current request. */
    public function isAuthenticated(): bool;

    /** The verified identity, or null for anonymous requests. */
    public function getIdentity(): ?UserIdentityInterface;

    /** The peer address (`REMOTE_ADDR`) recorded at authentication time, or null. */
    public function getClientIp(): ?string;
}
