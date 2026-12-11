<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Cache;

use Psr\Cache\CacheItemPoolInterface as PsrCacheItemPoolInterface;

/**
 * Waffle marker over PSR-6 (RFC-013), the twin of CacheInterface.
 *
 * It never gains a method in v1.x: a Waffle capability over PSR-6 (tags, warming) comes as a separate optional
 * interface, as StampedeProtectionInterface does for PSR-16.
 */
interface CacheItemPoolInterface extends PsrCacheItemPoolInterface {}
