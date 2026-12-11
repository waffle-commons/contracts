<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Core;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * A kernel capable of running work AFTER the response has been emitted to the client.
 *
 * The runtime invokes terminate() once for each request the kernel handled, after it emitted the response and before
 * reset(), so heavy post-response tasks (deferred work) never delay delivery of the response. Terminable support is
 * OPTIONAL: the runtime guards the call with `instanceof`, so a kernel that does not implement this interface simply
 * skips the post-response phase.
 */
interface TerminableInterface
{
    /**
     * Runs post-response tasks for the given request/response pair.
     *
     * Must not throw: catch and log post-response failures here; the client already holds the response, and the
     * runtime still calls reset() afterwards. A throw that escapes anyway is caught by the runtime, which reports it
     * and keeps serving.
     *
     * @param ServerRequestInterface $request  The request that was just handled.
     * @param ResponseInterface      $response The response that was just emitted.
     */
    public function terminate(ServerRequestInterface $request, ResponseInterface $response): void;
}
