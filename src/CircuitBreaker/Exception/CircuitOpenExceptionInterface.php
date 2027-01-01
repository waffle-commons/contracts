<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\CircuitBreaker\Exception;

use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;

/**
 * A call was refused because its circuit is open ([NET-03], RFC-024 §3.2): it failed fast, before any
 * connection.
 *
 * The marker stays transport-neutral. An HTTP client's breaker reports a refusal with an exception that is also a
 * `\Psr\Http\Client\ClientExceptionInterface`: sendRequest() and sendRequests() throw it, settleRequests() returns
 * it as the request's outcome. Its code is 503, the status the error handler renders. It is never retried.
 */
interface CircuitOpenExceptionInterface extends WaffleExceptionInterface {}
