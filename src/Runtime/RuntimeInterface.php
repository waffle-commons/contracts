<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Runtime;

use Waffle\Commons\Contracts\Core\KernelInterface;

/**
 * Runs a kernel for the life of one worker: FrankenPHP's resident worker loop, or a single request outside worker
 * mode, so one front controller serves both.
 */
interface RuntimeInterface
{
    /**
     * Boots `$kernel` once ({@see KernelInterface::boot()}, then {@see KernelInterface::configure()}), then for each
     * request: builds the PSR-7 request, {@see KernelInterface::handle()}s it, emits the response, calls
     * {@see \Waffle\Commons\Contracts\Core\TerminableInterface::terminate()} when the kernel implements it, and
     * always calls {@see KernelInterface::reset()}, even when a step failed, so request-scoped state never reaches
     * the next request.
     *
     * It returns after `$maxRequests` requests or on the worker's stop signal, and outside worker mode after the
     * one current request.
     *
     * Failures:
     *  - a boot failure propagates, and no request is served;
     *  - a malformed request (the factory's \InvalidArgumentException) is answered by the runtime itself with a
     *    last-resort 400; any other failure to build the request, and a kernel that throws, with a last-resort 500.
     *    Neither propagates;
     *  - a throw from emit() or terminate() is caught, and the worker keeps serving;
     *  - each failure the runtime contains is reported to its logger, when it has one;
     *  - a failed reset() propagates and ends the worker: state that could not be released must not reach the
     *    next request.
     *
     * @param positive-int $maxRequests The most requests this worker serves before the call returns.
     */
    public function loop(KernelInterface $kernel, int $maxRequests = 500): void;
}
