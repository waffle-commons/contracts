<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Validation;

/**
 * One failed constraint, reported by {@see ValidatorInterface::validate()}.
 */
interface ViolationInterface
{
    /** The failure message. */
    public function getMessage(): string;

    /** The failing property's path, or an empty string when the failure concerns the whole object. */
    public function getPropertyPath(): string;

    /** The validated object; the failing value is at getPropertyPath() when that is not empty. */
    public function getInvalidValue(): object;
}
