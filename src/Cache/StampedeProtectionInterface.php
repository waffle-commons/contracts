<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Cache;

use Waffle\Commons\Contracts\Cache\Exception\CacheBackendUnavailableExceptionInterface;
use Waffle\Commons\Contracts\Cache\Exception\InvalidCacheKeyExceptionInterface;

/**
 * Optional capability: cache adapters that protect against the [Cache Stampede]
 * (https://en.wikipedia.org/wiki/Cache_stampede) problem implement this in
 * addition to `CacheInterface`.
 *
 * The reference algorithm is XFetch (Vattani et al., 2015): when an entry is close to expiry, a worker may
 * recompute it early, with a probability that grows as the expiry nears, while the others keep reading the
 * still-valid value. The `$beta` parameter tunes that probability: a higher beta recomputes earlier.
 *
 * XFetch spreads recomputation over time; it does not lock. On a miss, or when the early-recompute draw fires,
 * each worker that sees it runs `$callback`, so it may run more than once at a time across workers: keep it free
 * of side effects. An implementation MAY lock.
 */
interface StampedeProtectionInterface
{
    /**
     * Returns the cached value for `$key`, or computes it with `$callback` on a miss or when the XFetch draw
     * decides the entry is about to expire, stores it for `$ttl` seconds and returns it.
     *
     * A `$ttl` of 0 or less returns the value and deletes the entry; a `$beta` of 0.0 or less disables early
     * recomputation; values follow the cache's JSON rule (a value JSON cannot encode is returned and its entry
     * deleted). An exception thrown by `$callback` propagates, and the entry stays as it was.
     *
     * @template T of string|int|float|bool|array<array-key, string|int|float|bool|array|null>|null
     *
     * @param callable(): T $callback Produces the value; it may run more than once at a time across workers.
     * @param int           $ttl      Seconds until the computed value expires.
     * @param float         $beta     XFetch tuning factor: `0.0` disables early recomputation, `1.0` (the
     *                                default, Constant::DEFAULT_BETA) is canonical XFetch, higher values
     *                                recompute earlier.
     *
     * @return T
     *
     * @throws InvalidCacheKeyExceptionInterface         When `$key` breaks the PSR-16 key rules.
     * @throws CacheBackendUnavailableExceptionInterface When the backend cannot be reached.
     */
    public function compute(
        string $key,
        callable $callback,
        int $ttl,
        float $beta = Constant::DEFAULT_BETA,
    ): string|int|float|bool|array|null;
}
