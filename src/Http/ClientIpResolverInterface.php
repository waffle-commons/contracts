<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Http;

use Psr\Http\Message\ServerRequestInterface;

/**
 * Resolves the client address behind a request ([NET-01]).
 *
 * Behind a reverse proxy or an ingress, the peer address (`REMOTE_ADDR`) is the proxy's, and
 * `X-Forwarded-For` holds whatever the client wrote unless a trusted proxy appended to it. An implementation
 * trusts the forwarded chain only from an explicit allow-list of proxy addresses, and returns the right-most
 * address that is not a trusted proxy, so a client cannot choose its own key. Every check bound to the client
 * address — rate limiting first — goes through it instead of reading `REMOTE_ADDR`.
 */
interface ClientIpResolverInterface
{
    /**
     * The client address of `$request`.
     *
     * @return string|null A valid IPv4 or IPv6 literal (one `inet_pton()` accepts), spelled as the request carried
     *                     it, or null when the request carries no valid peer address (a request built outside a
     *                     server). The literal is not normalized, so compare or key addresses in packed form.
     */
    public function resolve(ServerRequestInterface $request): ?string;
}
