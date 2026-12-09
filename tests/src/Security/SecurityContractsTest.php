<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Security;

use PHPUnit\Framework\Attributes\CoversNothing;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;
use Waffle\Commons\Contracts\Security\Csrf\Exception\CsrfExceptionInterface;
use Waffle\Commons\Contracts\Security\Exception\SecurityExceptionInterface;
use Waffle\Commons\Contracts\Security\SubjectResolverInterface;
use Waffle\Commons\Contracts\Security\VoterInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

/**
 * The frozen authorization signatures: one exception root, and a decision subject that is an object or null.
 */
#[CoversNothing]
final class SecurityContractsTest extends AbstractTestCase
{
    public function testSecurityExceptionsShareTheFrameworkRoot(): void
    {
        $security = new ReflectionClass(SecurityExceptionInterface::class);
        $csrf = new ReflectionClass(CsrfExceptionInterface::class);

        static::assertContains(WaffleExceptionInterface::class, $security->getInterfaceNames());
        static::assertContains(WaffleExceptionInterface::class, $csrf->getInterfaceNames());
    }

    public function testAResolvedSubjectIsAnObjectOrNull(): void
    {
        $type = new ReflectionMethod(SubjectResolverInterface::class, 'resolve')->getReturnType();

        static::assertInstanceOf(ReflectionNamedType::class, $type);
        static::assertSame('object', $type->getName());
        static::assertTrue($type->allowsNull());
    }

    public function testAVoterTakesAnOptionalObjectSubject(): void
    {
        $parameters = new ReflectionMethod(VoterInterface::class, 'decide')->getParameters();
        $subject = $parameters[1] ?? null;

        static::assertNotNull($subject);
        static::assertSame('subject', $subject->getName());
        static::assertTrue($subject->isDefaultValueAvailable());
        static::assertNull($subject->getDefaultValue());

        $type = $subject->getType();
        static::assertInstanceOf(ReflectionNamedType::class, $type);
        static::assertSame('object', $type->getName());
        static::assertTrue($type->allowsNull());
    }
}
