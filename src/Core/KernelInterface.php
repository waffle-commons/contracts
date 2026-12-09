<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Core;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Throwable;
use Waffle\Commons\Contracts\Config\Exception\InvalidConfigurationExceptionInterface;
use Waffle\Commons\Contracts\Container\ContainerInterface;
use Waffle\Commons\Contracts\Container\Exception\ContainerExceptionInterface;

/**
 * The application kernel: boots once per worker, then turns each PSR-7 request into a PSR-7 response.
 *
 * The lifecycle runs in this order: boot(), then configure(), then handle() for each request, with reset() after
 * each request.
 * - boot() then configure() run once per worker, before the first request. Both are idempotent: a second call
 *   changes nothing.
 * - configure() wires the container, then closes its registrations (LockableContainerInterface::lock()).
 * - handle() runs boot() and configure() first when they have not run yet.
 * - The runtime calls reset() after every request, even when handling failed, and calls terminate() between the
 *   response and reset() only when the kernel implements {@see TerminableInterface}.
 *
 * Closed for growth in v1: a new kernel capability arrives as a separate interface the runtime checks with
 * instanceof, as TerminableInterface does.
 */
interface KernelInterface
{
    /**
     * The service container the kernel resolves its collaborators from.
     *
     * Readable so that a test bridge can swap in test doubles between boot() and
     * configure(), before the container locks ([CARRY-04]). Application code
     * receives its dependencies through constructors and never uses this
     * property as a service locator.
     */
    public ContainerInterface $container { get; }

    /**
     * Boots the kernel: settles the environment it runs in. Runs once per worker, before configure(); idempotent.
     *
     * @return static The kernel, so that configure() can be chained.
     */
    public function boot(): static;

    /**
     * Configures the kernel: registers the application's services and the terminal request handler in the
     * container, then closes registration (LockableContainerInterface::lock()). Runs once per worker, after boot();
     * idempotent.
     *
     * A kernel refuses a container it cannot lock: it fails here rather than serve requests with registration open.
     * A failure here is a boot failure: the worker serves no request.
     *
     * @throws InvalidConfigurationExceptionInterface The configuration cannot be used (no application root, a value
     *                                                of the wrong type).
     * @throws ContainerExceptionInterface            The container cannot be locked, or a registration failed.
     */
    public function configure(): void;

    /**
     * Turns a request into its response.
     *
     * Application errors become responses inside the pipeline; a throw is a kernel failure, which the runtime
     * answers with a last-resort 500. When boot() and configure() have not run yet, handle() runs them first, and
     * their failures propagate.
     *
     * @param ServerRequestInterface $request The incoming HTTP request.
     *
     * @return ResponseInterface The response to emit.
     *
     * @throws ContainerExceptionInterface            The terminal request handler cannot be resolved from the
     *                                                container, or is not a request handler.
     * @throws InvalidConfigurationExceptionInterface The configuration cannot be used, when handle() runs
     *                                                configure() itself.
     */
    public function handle(ServerRequestInterface $request): ResponseInterface;

    /**
     * Ends a request: resets the container (its cascade over every ResettableInterface service) and the kernel's own
     * request-scoped collaborators, each step in isolation; the first failure is rethrown once every step ran.
     *
     * The runtime calls it after every request, after terminate(), even when handling failed. A throw ends the
     * worker: the runtime serves no further request on state it could not reset.
     *
     * KernelInterface deliberately does not extend ResettableInterface: the kernel is the cascade's root, never one
     * of its services.
     *
     * @throws Throwable The first failure a reset step raised.
     */
    public function reset(): void;
}
