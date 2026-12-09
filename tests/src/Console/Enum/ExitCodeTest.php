<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Console\Enum;

use Waffle\Commons\Contracts\Console\Enum\ExitCode;
use WaffleTests\Commons\Contracts\AbstractTestCase;

final class ExitCodeTest extends AbstractTestCase
{
    public function testSuccessIsZero(): void
    {
        static::assertSame(0, ExitCode::SUCCESS->value);
        static::assertSame(1, ExitCode::FAILURE->value);
    }

    public function testRawValuesFollowSysexits(): void
    {
        static::assertSame(64, ExitCode::USAGE->value);
        static::assertSame(65, ExitCode::DATA_ERR->value);
        static::assertSame(66, ExitCode::NO_INPUT->value);
        static::assertSame(77, ExitCode::NO_PERM->value);
        static::assertSame(78, ExitCode::CONFIG->value);
    }
}
