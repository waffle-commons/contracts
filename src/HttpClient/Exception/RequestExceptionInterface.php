<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\HttpClient\Exception;

use Psr\Http\Client\RequestExceptionInterface as PsrRequestExceptionInterface;

/**
 * Thrown when the request cannot be sent as it stands: it is malformed at the protocol level (e.g., an invalid
 * URI scheme or a broken HTTP version), or it names a target the client's outbound policy refuses. A host that
 * cannot be resolved is a network failure ({@see NetworkExceptionInterface}), as in PSR-18.
 *
 * Extends both the Waffle marker and PSR-18's request-exception marker so callers
 * using either type-hint will catch it. Carries the offending `RequestInterface`.
 */
interface RequestExceptionInterface extends HttpClientExceptionInterface, PsrRequestExceptionInterface {}
