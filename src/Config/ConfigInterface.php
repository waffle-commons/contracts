<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Config;

use Waffle\Commons\Contracts\Config\Exception\InvalidConfigurationExceptionInterface;

/**
 * The application's configuration: read-only, loaded at boot and shared by every request, never request-scoped.
 *
 * Keys are dot-separated paths into the loaded tree (`waffle.paths.root`). Each getter returns the value at
 * `$key` when it has the getter's type, and `$default` when the path leads to no value or to a null value. A value
 * of another type throws InvalidConfigurationExceptionInterface. Floating-point values have no getter in v1:
 * write them as strings and parse them.
 */
interface ConfigInterface
{
    /**
     * @throws InvalidConfigurationExceptionInterface When the value at `$key` is not an integer.
     */
    public function getInt(string $key, ?int $default = null): ?int;

    /**
     * @throws InvalidConfigurationExceptionInterface When the value at `$key` is not a string.
     */
    public function getString(string $key, ?string $default = null): ?string;

    /**
     * Returns the subtree under `$key` as loaded; lists keep their integer keys.
     *
     * @param array<array-key, string|int|float|bool|array|null>|null $default
     *
     * @return array<array-key, string|int|float|bool|array|null>|null
     *
     * @throws InvalidConfigurationExceptionInterface When the value at `$key` is not an array.
     */
    public function getArray(string $key, ?array $default = null): ?array;

    /**
     * @throws InvalidConfigurationExceptionInterface When the value at `$key` is not a boolean.
     */
    public function getBool(string $key, ?bool $default = null): ?bool;
}
