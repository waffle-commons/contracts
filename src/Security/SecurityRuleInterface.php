<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Security;

use Waffle\Commons\Contracts\Security\Exception\SecurityExceptionInterface;

/**
 * One rule of the structural security audit: {@see SecurityInterface::analyze()} applies every rule up to the
 * configured level.
 *
 * @internal Implemented and instantiated by the security component's level rules only: no public signature takes or
 *           returns it, and an application cannot register a rule. Excluded from the BC promise (BC-POLICY.md).
 */
interface SecurityRuleInterface
{
    /**
     * Checks $object against this rule, without side effect.
     *
     * @throws SecurityExceptionInterface When $object breaks the rule.
     */
    public function check(object $object): void;
}
