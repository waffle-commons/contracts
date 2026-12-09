<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Cache;

/**
 * Cache-subsystem constants (RFC-013).
 */
final class Constant
{
    /**
     * One hour, in seconds. Nothing applies it: an omitted TTL means the adapter's configured `default_ttl`,
     * else no expiry. Removed in 1.0.0-RC1.
     */
    #[\Deprecated(
        message: 'Nothing applies it: an omitted TTL means the adapter\'s configured default_ttl, else no expiry.',
        since: '0.1.0-beta8',
    )]
    public const int DEFAULT_TTL = 3_600;

    /**
     * PSR-16 §1.3 reserved characters in cache keys. Implementations MUST
     * reject keys containing any of these.
     */
    public const string RESERVED_CHARACTERS = '{}()/\\@:';

    /**
     * The longest key the Waffle adapters accept, in bytes. PSR-16 §1.3 requires every implementation to support
     * keys of up to 64 characters; the adapters refuse a longer key with InvalidCacheKeyExceptionInterface.
     */
    public const int MAX_KEY_LENGTH = 64;

    /** Canonical XFetch beta, the default `$beta` of StampedeProtectionInterface::compute(). */
    public const float DEFAULT_BETA = 1.0;

    // Adapter identifiers used by CacheBackendUnavailableExceptionInterface::getBackend().
    public const string BACKEND_ARRAY = 'array';
    public const string BACKEND_FILE = 'file';
    public const string BACKEND_REDIS = 'redis';
}
