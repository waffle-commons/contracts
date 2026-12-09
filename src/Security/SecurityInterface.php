<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Security;

use Waffle\Commons\Contracts\Security\Exception\SecurityExceptionInterface;

/**
 * Structural audit of a service object at the configured security level, run when the framework boots and when the
 * secure container resolves a service. It is not access control: request authorization belongs to the voters
 * ({@see VoterInterface}).
 *
 * analyze() has no side effect: it inspects the object and returns, or throws when the object fails the audit.
 */
interface SecurityInterface
{
    /**
     * Checks that $object is an instance of every class or interface in $expectations, then applies to it every rule
     * up to the configured level.
     *
     * @param object             $object       The service object to audit.
     * @param list<class-string> $expectations The classes or interfaces $object must be an instance of, all of them;
     *                                         an empty list skips that check.
     *
     * @throws SecurityExceptionInterface When $object fails an expectation or a rule.
     */
    public function analyze(object $object, array $expectations = []): void;
}
