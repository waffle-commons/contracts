<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Service;

/**
 * A service holding request-scoped state (FrankenPHP worker mode).
 *
 * reset() runs after every request: the container's reset() cascade, driven by
 * {@see \Waffle\Commons\Contracts\Core\KernelInterface::reset()}, calls it on every resettable service. It restores
 * the state the service had after boot, and must be idempotent and cheap. It should not throw; a throw does not stop
 * the other services' resets, and is rethrown once they all ran.
 *
 * Declare `implements ResettableInterface` on the class itself: the worker-safety gate (igor) does not follow
 * inherited interfaces.
 */
interface ResettableInterface
{
    /**
     * Restores the state the service had after boot.
     */
    public function reset(): void;
}
