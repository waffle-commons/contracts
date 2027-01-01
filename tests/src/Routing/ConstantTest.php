<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Routing;

use ReflectionClass;
use Waffle\Commons\Contracts\Routing\Constant;
use WaffleTests\Commons\Contracts\AbstractTestCase;

final class ConstantTest extends AbstractTestCase
{
    public function testIsFinalSoNoSubclassRedefinesAMethodName(): void
    {
        static::assertTrue(new ReflectionClass(Constant::class)->isFinal());
    }

    public function testMethodNamesAreUpperCaseTokens(): void
    {
        static::assertSame('GET', Constant::METHOD_GET);
        static::assertSame('POST', Constant::METHOD_POST);
        static::assertSame('PUT', Constant::METHOD_PUT);
        static::assertSame('PATCH', Constant::METHOD_PATCH);
        static::assertSame('DELETE', Constant::METHOD_DELETE);
    }
}
