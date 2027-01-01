<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Security\Attribute;

use Attribute;
use Waffle\Commons\Contracts\Security\VoterInterface;

/**
 * Declares an access requirement on a controller class or action: the named voter must grant the request.
 *
 * The attribute is repeatable, on the class and on the method. Every #[Voter] that applies to the dispatched action
 * counts, class-level and method-level alike. The authorization layer resolves each named voter through the service
 * container and calls its {@see VoterInterface::decide()}; access is granted only when every voter grants it
 * (consensus), so a single refusal denies the request (403). A name that is not a class, that the container cannot
 * resolve, or whose class does not implement VoterInterface is a configuration error, which denies the request too
 * (500, fail-closed).
 *
 * An action that carries no #[Voter] at all is denied unless its method is marked {@see PublicAccess}.
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
final readonly class Voter
{
    /**
     * @param class-string<VoterInterface> $name The voter class, e.g. `App\Voter\OwnerVoter::class`.
     */
    public function __construct(
        public string $name,
    ) {}
}
