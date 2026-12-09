<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Auth\Exception;

/**
 * Marker for the anti-replay rule (RFC-021 §4.3): raised when the assertion's
 * `exp` is not in the future, or its `iat` is in the future. A window wider
 * than `Constant::ASSERTION_TTL` (a fixed mandate) raises
 * {@see InvalidAssertionExceptionInterface} instead.
 *
 * Concrete implementations default to HTTP 403.
 */
interface ExpiredAssertionExceptionInterface extends InvalidAssertionExceptionInterface {}
