<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\RateLimit\Exception;

use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;

/**
 * The shared state of a rate limiter or a circuit breaker is unavailable: the storage backend is unreachable or
 * refused an operation ([NET-01], [NET-03]).
 *
 * Thrown by {@see \Waffle\Commons\Contracts\RateLimit\LimiterStateStorageInterface} and
 * {@see \Waffle\Commons\Contracts\CircuitBreaker\CircuitStateStorageInterface}; the limiter applies its
 * `on_storage_failure` mode, the breaker behaves as closed (RFC-024 §5.2). Catch this interface, never a storage's
 * concrete class. It stays in `RateLimit\Exception` although the circuit breaker shares it.
 */
interface StateStorageExceptionInterface extends WaffleExceptionInterface {}
