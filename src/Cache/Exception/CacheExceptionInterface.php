<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Cache\Exception;

use Psr\Cache\CacheException as PsrCacheException;
use Psr\SimpleCache\CacheException as PsrSimpleCacheException;
use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;

/**
 * Marker for any failure raised by the Waffle Cache subsystem.
 *
 * Extends the framework's exception root, `WaffleExceptionInterface` (so `\Throwable`),
 * `Psr\SimpleCache\CacheException` and `Psr\Cache\CacheException`, so callers may catch the root, this marker,
 * the PSR-16 marker or the PSR-6 marker. Its sub-interfaces (`InvalidCacheKeyExceptionInterface`,
 * `CacheBackendUnavailableExceptionInterface`) descend from it.
 */
interface CacheExceptionInterface extends WaffleExceptionInterface, PsrSimpleCacheException, PsrCacheException {}
