<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\RateLimit\Exception;

use RuntimeException;
use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;
use Waffle\Commons\Contracts\RateLimit\Exception\StateStorageExceptionInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

final class StateStorageExceptionInterfaceTest extends AbstractTestCase
{
    public function testAStorageFailureSitsUnderTheExceptionRoot(): void
    {
        $failure = new class('The limiter storage is unreachable.') extends RuntimeException implements
            StateStorageExceptionInterface {};

        static::assertInstanceOf(WaffleExceptionInterface::class, $failure, 'one exception root (D-102, D-126)');
    }
}
