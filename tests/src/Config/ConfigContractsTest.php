<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Config;

use ReflectionClass;
use ReflectionMethod;
use Throwable;
use Waffle\Commons\Contracts\Config\ConfigInterface;
use Waffle\Commons\Contracts\Config\Exception\InvalidConfigurationExceptionInterface;
use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

use function array_map;

final class ConfigContractsTest extends AbstractTestCase
{
    public function testTheConfigurationHasFourTypedGettersAndNoFloatGetter(): void
    {
        $methods = new ReflectionClass(ConfigInterface::class)->getMethods();

        static::assertSame(
            ['getInt', 'getString', 'getArray', 'getBool'],
            array_map(static fn(ReflectionMethod $method): string => $method->name, $methods),
        );
    }

    public function testAnInvalidConfigurationIsAThrowableUnderTheExceptionRoot(): void
    {
        $marker = new ReflectionClass(InvalidConfigurationExceptionInterface::class);

        static::assertTrue($marker->isSubclassOf(WaffleExceptionInterface::class));
        static::assertTrue($marker->isSubclassOf(Throwable::class));
    }
}
