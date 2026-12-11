<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Console;

use ReflectionClass;
use ReflectionMethod;
use Waffle\Commons\Contracts\Console\Constant;
use Waffle\Commons\Contracts\Console\Exception\CommandNotFoundExceptionInterface;
use Waffle\Commons\Contracts\Console\Exception\ConsoleExceptionInterface;
use Waffle\Commons\Contracts\Console\Exception\InvalidArgumentExceptionInterface;
use Waffle\Commons\Contracts\Console\InputInterface;
use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

use function array_map;

final class ConsoleContractsTest extends AbstractTestCase
{
    public function testTheReservedBuiltInsAndTheParsingConstantsAreStable(): void
    {
        static::assertSame('list', Constant::COMMAND_LIST);
        static::assertSame('help', Constant::COMMAND_HELP);
        static::assertSame('Waffle', Constant::DEFAULT_APP_NAME);
        static::assertSame('--', Constant::OPTION_PREFIX_LONG);
        static::assertSame('-', Constant::OPTION_PREFIX_SHORT);
    }

    public function testAnInputBindsItsArgumentNamesThroughACopy(): void
    {
        $methods = new ReflectionClass(InputInterface::class)->getMethods();
        $wither = new ReflectionMethod(InputInterface::class, 'withArgumentNames');

        static::assertSame('static', (string) $wither->getReturnType());
        static::assertSame(
            [
                'getArgument',
                'withArgumentNames',
                'getOption',
                'hasOption',
                'getArguments',
                'getOptions',
                'getRawArguments',
            ],
            array_map(static fn(ReflectionMethod $method): string => $method->name, $methods),
        );
    }

    public function testEveryConsoleFailureDescendsFromTheExceptionRoot(): void
    {
        $markers = [
            ConsoleExceptionInterface::class,
            CommandNotFoundExceptionInterface::class,
            InvalidArgumentExceptionInterface::class,
        ];

        foreach ($markers as $marker) {
            static::assertTrue(new ReflectionClass($marker)->isSubclassOf(WaffleExceptionInterface::class), $marker);
        }
    }
}
