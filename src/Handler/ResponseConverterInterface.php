<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Handler;

use Psr\Http\Message\ResponseInterface;

/**
 * Converts what a controller action returned into a PSR-7 response.
 *
 * The default dispatcher returns a {@see ResponseInterface} result as it is and never passes one here; an
 * implementation that receives one anyway passes it through unchanged. A resource is not a valid result: the
 * dispatcher refuses it before conversion.
 */
interface ResponseConverterInterface
{
    /**
     * Converts a controller return value to a PSR-7 Response.
     *
     * @param int|float|string|bool|array<array-key, string|int|float|bool|array|object|null>|object|null $result
     *        The value returned by the controller.
     *
     * @return ResponseInterface The converted HTTP response.
     *
     * @throws \RuntimeException When no conversion strategy accepts the value.
     * @throws \JsonException When the value is converted to JSON and cannot be encoded.
     */
    public function convert(int|float|string|bool|array|object|null $result): ResponseInterface;
}
