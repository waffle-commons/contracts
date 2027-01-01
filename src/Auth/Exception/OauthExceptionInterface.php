<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Auth\Exception;

/**
 * Marker for OAuth2/OIDC flow failures (RFC-021 §4.5): unreachable or
 * malformed discovery documents, provider error responses at the token
 * endpoint, and transaction (`state`/`nonce`/PKCE) violations.
 *
 * Default 502 (the provider is unreachable or answers out of contract); 403
 * when an OAuth transaction is rejected.
 */
interface OauthExceptionInterface extends AuthExceptionInterface {}
