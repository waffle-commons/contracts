<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\HttpClient;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Concurrent extension of the PSR-18 client surface (ASYNC-02).
 *
 * Lets a consumer depend on the concurrency capability through a contract instead
 * of the concrete client, keeping the dependency perimeter clean. Implementations
 * resolve a batch of outgoing requests in parallel (one shared multi-handle loop),
 * so N requests complete in roughly the wall-clock of the slowest single request.
 */
interface ConcurrentClientInterface
{
    /**
     * Resolve a batch of requests concurrently, preserving the input keys.
     *
     * An empty batch returns []. Every request is sent concurrently; on failure the first failure in key order
     * is thrown once the batch has been driven, and the other outcomes are lost although their requests may have
     * reached the upstream: use {@see SettlingClientInterface::settleRequests()} when they matter.
     *
     * @param array<array-key, RequestInterface> $requests
     *
     * @return array<array-key, ResponseInterface>
     *
     * @throws \Psr\Http\Client\ClientExceptionInterface The first failure in key order, once the batch has been
     *                                                   driven.
     */
    public function sendRequests(array $requests): array;

    /**
     * Returns a promise for a single request without blocking. The transfer may start at once or only when the
     * promise is waited on; the promise settles when {@see PromiseInterface::wait()} drives it to completion.
     *
     * @throws \Psr\Http\Client\ClientExceptionInterface When the request is refused before any transfer starts.
     */
    public function promise(RequestInterface $request): PromiseInterface;
}
