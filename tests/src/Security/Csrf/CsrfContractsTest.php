<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Security\Csrf;

use DateTimeImmutable;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionParameter;
use Waffle\Commons\Contracts\Security\Csrf\CsrfTokenInterface;
use Waffle\Commons\Contracts\Security\Csrf\CsrfTokenManagerInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

/**
 * The frozen CSRF signatures: a token never reads the clock, and the manager binds a token to an id and a binding,
 * parameter names that named arguments make part of the API.
 */
#[CoversNothing]
final class CsrfContractsTest extends AbstractTestCase
{
    public function testIsExpiredRequiresTheCallersTime(): void
    {
        $parameters = new ReflectionMethod(CsrfTokenInterface::class, 'isExpired')->getParameters();
        $now = $parameters[0] ?? null;

        static::assertCount(1, $parameters);
        static::assertNotNull($now);
        static::assertSame('now', $now->getName());
        static::assertFalse($now->isOptional());

        $type = $now->getType();
        static::assertInstanceOf(ReflectionNamedType::class, $type);
        static::assertSame(DateTimeImmutable::class, $type->getName());
        static::assertFalse($type->allowsNull());
    }

    /**
     * @return iterable<string, array{string, list<string>}>
     */
    public static function managerMethods(): iterable
    {
        yield 'issue' => ['issue', ['id', 'binding', 'ttlSeconds']];
        yield 'validate' => ['validate', ['id', 'binding', 'candidate']];
        yield 'refresh' => ['refresh', ['id', 'binding']];
    }

    /**
     * @param list<string> $expected
     */
    #[DataProvider('managerMethods')]
    public function testTheManagerBindsATokenToAnIdAndABinding(string $method, array $expected): void
    {
        $names = array_map(
            static fn(ReflectionParameter $parameter): string => $parameter->getName(),
            new ReflectionMethod(CsrfTokenManagerInterface::class, $method)->getParameters(),
        );

        static::assertSame($expected, $names);
    }
}
