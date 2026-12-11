<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Validation;

use PHPUnit\Framework\Attributes\CoversNothing;
use ReflectionMethod;
use ReflectionNamedType;
use Waffle\Commons\Contracts\Validation\ViolationInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

/**
 * The frozen validation signatures: a violation reports the validated object, never an untyped value.
 */
#[CoversNothing]
final class ValidationContractsTest extends AbstractTestCase
{
    public function testAViolationReportsTheValidatedObject(): void
    {
        $type = new ReflectionMethod(ViolationInterface::class, 'getInvalidValue')->getReturnType();

        static::assertInstanceOf(ReflectionNamedType::class, $type);
        static::assertSame('object', $type->getName());
        static::assertFalse($type->allowsNull());
    }
}
