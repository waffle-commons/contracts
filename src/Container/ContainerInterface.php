<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Container;

use Psr\Container\ContainerInterface as PsrContainerInterface;
use Throwable;
use Waffle\Commons\Contracts\Container\Exception\ContainerExceptionInterface;
use Waffle\Commons\Contracts\Container\Exception\NotFoundExceptionInterface;
use Waffle\Commons\Contracts\Service\ResettableInterface;

/**
 * The Waffle service container: a PSR-11 container whose entries are services, registered while the kernel boots and
 * shared by every request a worker serves.
 *
 * Every implementation follows three rules:
 * - has() is true when an entry is registered under the id or the id names a class the container can autowire.
 * - reset() resets every built service that implements ResettableInterface, each in isolation, and rethrows the first
 *   failure once every service was reset. The kernel calls it after every request.
 * - Registration closes when the container locks ({@see LockableContainerInterface}): from then on set() throws a
 *   ContainerExceptionInterface, while get(), has() and reset() keep working.
 *
 * Closed for growth in v1: a new container capability arrives as a separate interface checked with instanceof, as
 * locking does.
 */
interface ContainerInterface extends PsrContainerInterface, ResettableInterface
{
    /**
     * Returns the entry for $id.
     *
     * PSR-11 types an entry as any value; a Waffle container holds services, so every entry is an object, and callers
     * narrow it to the type they need with instanceof. The container refuses a factory result that is not an object
     * with a ContainerExceptionInterface.
     *
     * @param string $id Identifier of the entry to look for.
     *
     * @throws NotFoundExceptionInterface  No entry is registered and $id names no autowirable class.
     * @throws ContainerExceptionInterface The entry exists but cannot be built (circular dependency, failing factory,
     *                                     a factory result that is not an object).
     */
    #[\Override]
    public function get(string $id): object;

    /**
     * Whether get() can return an entry for $id: true when an entry is registered under $id or $id names a class
     * the container can autowire.
     *
     * True does not promise that get() succeeds: building the entry can still fail.
     *
     * @param string $id Identifier of the entry to look for.
     */
    #[\Override]
    public function has(string $id): bool;

    /**
     * Registers a service under $id while the kernel boots.
     *
     * A Closure is a factory, called once with the container and memoised; any other object is the shared instance;
     * a string is a class name to autowire. An implementation may accept a wider type.
     *
     * @param string              $id       The service identifier, usually a class or interface name.
     * @param object|class-string $concrete The factory, the shared instance, or the class to autowire.
     *
     * @throws ContainerExceptionInterface When registration is closed (the container is locked) or $id is a protected
     *                                     core service.
     */
    public function set(string $id, object|string $concrete): void;

    /**
     * Resets every built service that implements ResettableInterface, each in isolation: a throwing reset() never
     * skips the services after it, which would otherwise keep their request state on a resident worker.
     * Registrations and the lock are left as they are.
     *
     * @throws Throwable The first failure a service's reset() raised, after every service was reset.
     */
    #[\Override]
    public function reset(): void;
}
