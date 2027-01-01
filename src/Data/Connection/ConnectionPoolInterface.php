<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Data\Connection;

use Waffle\Commons\Contracts\Service\ResettableInterface;

/**
 * Worker-safe pool of reusable backend connections.
 *
 * Designed for FrankenPHP resident-worker mode: a small set of connections is
 * kept warm across requests instead of being opened and torn down per request.
 * The pool is backend-neutral — it leases {@see ConnectionInterface} handles that
 * wrap a relational `PDO`, a Redis client, or any other driver — so relational and
 * key-value pooling share one contract. Relational consumers depend on the
 * narrowed {@see RelationalConnectionPoolInterface} for typed `PDO` access.
 *
 * Implementations MUST health-check a connection before dispensing it
 * ("heal-on-lease"): a dropped socket is transparently re-established so a single
 * dead connection never surfaces to the caller.
 *
 * Worker-safe and resettable: reset() returns every borrowed lease to the idle
 * set, rolls back any open transaction and ends any request scope.
 */
interface ConnectionPoolInterface extends ResettableInterface
{
    /**
     * Borrow a healthy connection lease from the pool.
     *
     * The returned lease wraps a handle that has passed a lightweight liveness
     * probe; a dropped socket is reconnected transparently before the lease is
     * returned.
     *
     * @throws \Waffle\Commons\Contracts\Data\Exception\DatabaseExceptionInterface
     *         When the pool is saturated or no healthy connection can be
     *         established. An implementation may wait for a release first; data's
     *         pools throw at once.
     */
    public function acquire(): ConnectionInterface;

    /**
     * Return a previously acquired lease to the idle set for later reuse.
     *
     * The caller commits or rolls back any transaction it began on the lease
     * before releasing it, and never uses or releases a lease again once
     * released. Releasing a lease this pool did not issue is a no-op.
     */
    public function release(ConnectionInterface $connection): void;
}
