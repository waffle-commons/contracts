<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Validation;

/**
 * Immutable outcome of {@see ValidatorInterface::validate()}: isValid() is true exactly when getViolations() is empty.
 */
interface ValidationResultInterface
{
    public function isValid(): bool;

    /**
     * @return list<ViolationInterface>
     */
    public function getViolations(): array;
}
