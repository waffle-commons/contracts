<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Cache\Exception;

use Psr\Cache\InvalidArgumentException as PsrCacheInvalidArgumentException;
use Psr\SimpleCache\InvalidArgumentException as PsrSimpleCacheInvalidArgumentException;

/**
 * Thrown when a cache key violates the key rules PSR-16 §1.3 and PSR-6 share (reserved character set, length,
 * or empty key), by the PSR-16 cache and the PSR-6 pool alike.
 *
 * Extends the Waffle marker and both PSRs' invalid-argument markers, so callers using any of these type-hints
 * catch it (PSR-6 requires `Psr\Cache\InvalidArgumentException` for an invalid key).
 */
interface InvalidCacheKeyExceptionInterface extends
    CacheExceptionInterface,
    PsrSimpleCacheInvalidArgumentException,
    PsrCacheInvalidArgumentException
{
    /** Returns the offending key (verbatim, as supplied by the caller). */
    public function getKey(): string;
}
