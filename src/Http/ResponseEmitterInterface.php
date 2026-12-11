<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Http;

use Psr\Http\Message\ResponseInterface;

/**
 * Sends a PSR-7 response to the client through the SAPI: status line, headers, then body.
 *
 * Called once per request, after the pipeline; keeps no state.
 */
interface ResponseEmitterInterface
{
    /**
     * Writes `$response` to the SAPI output, reading its body stream to the end (a seekable body is rewound
     * first).
     *
     * @throws \RuntimeException When headers were already sent (nothing is written), or when the body stream
     *                           cannot be read (the status line and headers may already be out).
     */
    public function emit(ResponseInterface $response): void;
}
