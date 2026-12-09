<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Enum;

use Waffle\Commons\Contracts\Constant\Constant;
use Waffle\Commons\Contracts\Enum\Failsafe;
use WaffleTests\Commons\Contracts\AbstractTestCase;

final class FailsafeTest extends AbstractTestCase
{
    public function testTheCasesAreBackedByTheSharedConstants(): void
    {
        static::assertSame(Constant::ENABLED, Failsafe::ENABLED->value);
        static::assertSame(Constant::DISABLED, Failsafe::DISABLED->value);
        static::assertSame(Failsafe::ENABLED, Failsafe::from('enabled'));
    }

    public function testTheSetIsClosed(): void
    {
        // A closed enum (BC-POLICY.md): a case added here breaks every exhaustive match on it.
        static::assertSame([Failsafe::ENABLED, Failsafe::DISABLED], Failsafe::cases());
    }
}
