<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Auth\Exception;

/**
 * Marker for the fail-closed boot rule (RFC-021 §4.2): raised at construction
 * (fail-closed boot, default 500) when a key the bridge needs is missing or
 * weaker than `Constant::MIN_SECRET_BYTES` bytes of key material (the rule
 * stated on that constant). A misconfigured bridge must never degrade into an
 * unauthenticated bypass.
 *
 * Concrete implementations default to HTTP 500.
 */
interface MissingAuthSecretExceptionInterface extends AuthExceptionInterface {}
