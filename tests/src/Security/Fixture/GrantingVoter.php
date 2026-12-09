<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Security\Fixture;

use Waffle\Commons\Contracts\Auth\SecurityContextInterface;
use Waffle\Commons\Contracts\Security\VoterInterface;

/**
 * A voter that grants every request, so `#[Voter]` can name a real VoterInterface class in the contract tests.
 */
final class GrantingVoter implements VoterInterface
{
    #[\Override]
    public function decide(SecurityContextInterface $ctx, ?object $subject = null): bool
    {
        return true;
    }
}
