<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Security;

use Waffle\Commons\Contracts\Auth\SecurityContextInterface;
use Waffle\Commons\Contracts\Security\Attribute\Voter;

/**
 * Decides one access requirement, declared with {@see Voter} on a controller class or action.
 *
 * Implementations MUST be stateless: the authorization layer resolves voters through the container and may reuse a
 * single instance across requests, so never hold per-request state on a voter — read everything from $ctx and
 * $subject.
 */
interface VoterInterface
{
    /**
     * Decides whether the requirement is met for the current request.
     *
     * Called by the authorization layer for every #[Voter] that applies to the dispatched action, once the route is
     * matched; access is granted only when every voter returns true (consensus). Deny by returning false: an exception
     * thrown here is not a denial, it propagates and fails the request.
     *
     * @param SecurityContextInterface $ctx     The request-scoped security context: the authenticated identity, if
     *                                          any (the request may be anonymous).
     * @param object|null              $subject The resource under decision: the domain object the subject resolver
     *                                          returned or the caller supplied, else the PSR-7 request, else null.
     * @return bool True if access is granted, false otherwise.
     */
    public function decide(SecurityContextInterface $ctx, ?object $subject = null): bool;
}
