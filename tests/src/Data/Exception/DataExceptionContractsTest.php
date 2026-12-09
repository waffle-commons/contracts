<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Data\Exception;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use Waffle\Commons\Contracts\Data\Exception\DatabaseExceptionInterface;
use Waffle\Commons\Contracts\Data\Exception\SecurityPathViolationExceptionInterface;
use Waffle\Commons\Contracts\Data\Exception\UnauthenticatedAccessExceptionInterface;
use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

/**
 * The data exception markers sit under the framework root, so a catch on the root sees every persistence failure.
 */
#[CoversNothing]
final class DataExceptionContractsTest extends AbstractTestCase
{
    /**
     * @return iterable<string, array{class-string}>
     */
    public static function markers(): iterable
    {
        yield 'the persistence root' => [DatabaseExceptionInterface::class];
        yield 'a path outside the isolation boundaries' => [SecurityPathViolationExceptionInterface::class];
        yield 'a guarded operation without an identity' => [UnauthenticatedAccessExceptionInterface::class];
    }

    /**
     * @param class-string $marker
     */
    #[DataProvider('markers')]
    public function testEveryDataMarkerIsAFrameworkFailure(string $marker): void
    {
        static::assertTrue(is_subclass_of($marker, WaffleExceptionInterface::class));
    }
}
