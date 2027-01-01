<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Container;

use Waffle\Commons\Contracts\Container\Exception\ContainerExceptionInterface;

/**
 * A container whose registrations can be closed.
 *
 * lock() runs once, at the end of the kernel's configure(); afterwards set() throws a ContainerExceptionInterface
 * while get(), has() and reset() keep working. The kernel refuses a container that does not implement this
 * interface, rather than serve requests with registration still open.
 */
interface LockableContainerInterface extends ContainerInterface
{
    /**
     * Closes registration: every later set() throws a ContainerExceptionInterface.
     *
     * Idempotent: a second call leaves the container locked. reset() never unlocks it.
     *
     * @throws ContainerExceptionInterface The container cannot close its registrations: a decorator whose inner
     *                                     container cannot lock, or a check the implementation runs when it locks
     *                                     failed.
     */
    public function lock(): void;
}
