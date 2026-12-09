<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Validation;

/**
 * Validates an object and reports its violations in the result.
 *
 * An object that declares no rules is valid. A failing constraint is reported, never thrown; any other exception
 * propagates. An implementation reports the violations it detects and may stop at the first, as utils'
 * AssertValidator does (a {@see SelfValidatingInterface} object fails fast).
 */
interface ValidatorInterface
{
    /**
     * @param object       $value  The object to validate.
     * @param list<string> $groups Validation groups to run; an implementation without group support ignores it and
     *                             runs every rule.
     */
    public function validate(object $value, array $groups = []): ValidationResultInterface;
}
