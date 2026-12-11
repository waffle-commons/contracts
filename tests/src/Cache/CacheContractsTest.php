<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Cache;

use Deprecated;
use Psr\Cache\CacheException as PsrCacheException;
use Psr\Cache\InvalidArgumentException as PsrCacheInvalidArgumentException;
use Psr\SimpleCache\CacheException as PsrSimpleCacheException;
use Psr\SimpleCache\InvalidArgumentException as PsrSimpleCacheInvalidArgumentException;
use ReflectionClass;
use ReflectionClassConstant;
use ReflectionMethod;
use ReflectionParameter;
use ReflectionUnionType;
use Waffle\Commons\Contracts\Cache\Constant;
use Waffle\Commons\Contracts\Cache\Exception\CacheExceptionInterface;
use Waffle\Commons\Contracts\Cache\Exception\InvalidCacheKeyExceptionInterface;
use Waffle\Commons\Contracts\Cache\StampedeProtectionInterface;
use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

final class CacheContractsTest extends AbstractTestCase
{
    public function testKeyRulesFollowPsr16(): void
    {
        static::assertSame('{}()/\\@:', Constant::RESERVED_CHARACTERS);
        static::assertSame(64, Constant::MAX_KEY_LENGTH);
    }

    public function testBackendIdentifiersAndTheXfetchDefaultAreStable(): void
    {
        static::assertSame('array', Constant::BACKEND_ARRAY);
        static::assertSame('file', Constant::BACKEND_FILE);
        static::assertSame('redis', Constant::BACKEND_REDIS);
        static::assertSame(1.0, Constant::DEFAULT_BETA);
    }

    public function testTheUnusedDefaultTtlIsDeprecatedSinceBeta8(): void
    {
        $constant = new ReflectionClassConstant(Constant::class, 'DEFAULT_TTL');

        $since = [];
        foreach ($constant->getAttributes(Deprecated::class) as $attribute) {
            $since[] = $attribute->newInstance()->since;
        }

        static::assertTrue($constant->isDeprecated());
        static::assertSame(['0.1.0-beta8'], $since);
    }

    public function testComputeReturnsAJsonValueAndDefaultsToTheCanonicalBeta(): void
    {
        $returnType = new ReflectionMethod(StampedeProtectionInterface::class, 'compute')->getReturnType();
        $beta = new ReflectionParameter([StampedeProtectionInterface::class, 'compute'], 'beta');

        static::assertInstanceOf(ReflectionUnionType::class, $returnType);
        static::assertSame('array|string|int|float|bool|null', (string) $returnType);
        static::assertTrue($beta->isDefaultValueConstant());
        static::assertSame(Constant::class . '::DEFAULT_BETA', $beta->getDefaultValueConstantName());
    }

    public function testTheCacheRootDescendsFromTheExceptionRootAndFromPsr16(): void
    {
        $marker = new ReflectionClass(CacheExceptionInterface::class);

        static::assertTrue($marker->isSubclassOf(WaffleExceptionInterface::class));
        static::assertTrue($marker->isSubclassOf(PsrSimpleCacheException::class));
        static::assertTrue($marker->isSubclassOf(PsrCacheException::class));
    }

    public function testAnInvalidKeyIsBothAPsr16AndAPsr6InvalidArgument(): void
    {
        $marker = new ReflectionClass(InvalidCacheKeyExceptionInterface::class);

        static::assertTrue($marker->isSubclassOf(CacheExceptionInterface::class));
        static::assertTrue($marker->isSubclassOf(PsrSimpleCacheInvalidArgumentException::class));
        static::assertTrue($marker->isSubclassOf(PsrCacheInvalidArgumentException::class));
    }
}
