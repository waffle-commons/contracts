<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Constant;

use Deprecated;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionClass;
use ReflectionClassConstant;
use Waffle\Commons\Contracts\Constant\Constant;
use WaffleTests\Commons\Contracts\AbstractTestCase;

final class ConstantTest extends AbstractTestCase
{
    /** The members frozen for v1.x: environment, routing request attributes, Failsafe values. */
    private const array FROZEN = [
        'APP_ENV',
        'APP_DEBUG',
        'ENV_DEV',
        'ENV_TEST',
        'ENV_STAGING',
        'ENV_PROD',
        'ATTR_CLASSNAME',
        'CLASSNAME',
        'ATTR_METHOD',
        'METHOD',
        'ATTR_PARAMS',
        'PARAMS',
        'ATTR_ARGUMENTS',
        'ARGUMENTS',
        'ATTR_PATH',
        'PATH',
        'ATTR_NAME',
        'NAME',
        'ENABLED',
        'DISABLED',
    ];

    /** The framework literals marked `@internal` (D-071). */
    private const array INTERNAL = [
        'CURRENT_DIR',
        'PREVIOUS_DIR',
        'PHPEXT',
        'EMPTY_STRING',
        'ARRAY_SEPARATOR_ALL',
        'TYPE_MIXED',
        'TYPE_VOID',
    ];

    /** The members deprecated in 0.1.0-beta8 and removed in 1.0.0-RC1 (D-065 to D-069). */
    private const array DEPRECATED = [
        'SECURITY_LEVEL0',
        'SECURITY_LEVEL1',
        'SECURITY_LEVEL2',
        'SECURITY_LEVEL3',
        'SECURITY_LEVEL4',
        'SECURITY_LEVEL5',
        'SECURITY_LEVEL6',
        'SECURITY_LEVEL7',
        'SECURITY_LEVEL8',
        'SECURITY_LEVEL9',
        'SECURITY_LEVEL10',
        'ENV_DEFAULT',
        'ENV_EXCEPTION',
        'FAILSAFE_DEFAULT',
        'QUESTIONMARK',
        'DEFAULT',
        'DEFAULT_DATA',
        'WEB',
        'REQUEST_URI',
        'TYPE_STRING',
        'TYPE_INT',
        'DS_STORE',
        'METHOD_GET',
        'METHOD_POST',
        'ATTR_CONTROLLER',
        'CONTROLLER',
    ];

    public function testEnvironmentKeysAndNamesKeepTheirValues(): void
    {
        self::assertSame('APP_ENV', Constant::APP_ENV);
        self::assertSame('APP_DEBUG', Constant::APP_DEBUG);
        self::assertSame(['dev', 'test', 'staging', 'prod'], [
            Constant::ENV_DEV,
            Constant::ENV_TEST,
            Constant::ENV_STAGING,
            Constant::ENV_PROD,
        ]);
    }

    public function testAttributePrefixingIsConsistent(): void
    {
        self::assertSame('_' . Constant::CLASSNAME, Constant::ATTR_CLASSNAME);
        self::assertSame('_' . Constant::METHOD, Constant::ATTR_METHOD);
        self::assertSame('_' . Constant::PARAMS, Constant::ATTR_PARAMS);
        self::assertSame('_' . Constant::ARGUMENTS, Constant::ATTR_ARGUMENTS);
        self::assertSame('_' . Constant::PATH, Constant::ATTR_PATH);
        self::assertSame('_' . Constant::NAME, Constant::ATTR_NAME);
    }

    public function testRouteAttributesKeepTheNamesTheRoutingMiddlewarePublishes(): void
    {
        // Applications read `$request->getAttribute('_params')` as documented: renaming a key breaks them.
        self::assertSame('_classname', Constant::ATTR_CLASSNAME);
        self::assertSame('_method', Constant::ATTR_METHOD);
        self::assertSame('_params', Constant::ATTR_PARAMS);
        self::assertSame('_arguments', Constant::ATTR_ARGUMENTS);
        self::assertSame('_path', Constant::ATTR_PATH);
        self::assertSame('_name', Constant::ATTR_NAME);
    }

    public function testFailsafeValuesKeepTheirValues(): void
    {
        self::assertSame('enabled', Constant::ENABLED);
        self::assertSame('disabled', Constant::DISABLED);
    }

    public function testEveryMemberIsFrozenInternalOrDeprecated(): void
    {
        $members = array_map(
            static fn(ReflectionClassConstant $constant): string => $constant->getName(),
            new ReflectionClass(Constant::class)->getReflectionConstants(),
        );
        $classified = [...self::FROZEN, ...self::INTERNAL, ...self::DEPRECATED];

        sort($members);
        sort($classified);

        self::assertSame($classified, $members);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function frozenMembers(): iterable
    {
        foreach (self::FROZEN as $name) {
            yield $name => [$name];
        }
    }

    #[DataProvider('frozenMembers')]
    public function testFrozenMembersAreNeitherInternalNorDeprecated(string $name): void
    {
        $constant = new ReflectionClassConstant(Constant::class, $name);

        self::assertFalse($constant->isDeprecated());
        self::assertStringNotContainsString('@internal', (string) $constant->getDocComment());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function internalMembers(): iterable
    {
        foreach (self::INTERNAL as $name) {
            yield $name => [$name];
        }
    }

    #[DataProvider('internalMembers')]
    public function testFrameworkLiteralsAreInternal(string $name): void
    {
        $constant = new ReflectionClassConstant(Constant::class, $name);

        self::assertFalse($constant->isDeprecated());
        self::assertStringContainsString('@internal', (string) $constant->getDocComment());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function deprecatedMembers(): iterable
    {
        foreach (self::DEPRECATED as $name) {
            yield $name => [$name];
        }
    }

    #[DataProvider('deprecatedMembers')]
    public function testUnreadMembersAreDeprecatedSinceBeta8(string $name): void
    {
        // Read through reflection only: reading the value itself would raise the deprecation.
        $constant = new ReflectionClassConstant(Constant::class, $name);
        $attribute = $constant->getAttributes(Deprecated::class)[0] ?? null;

        self::assertTrue($constant->isDeprecated());
        self::assertNotNull($attribute);
        self::assertSame('0.1.0-beta8', $attribute->newInstance()->since);
        self::assertNotSame('', (string) $attribute->newInstance()->message);
    }
}
