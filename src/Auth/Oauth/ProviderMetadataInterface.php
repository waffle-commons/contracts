<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Auth\Oauth;

/**
 * Immutable OAuth2/OIDC provider metadata (RFC-021 §4.5): the endpoints and
 * issuer a relying party needs, as published by the provider's discovery
 * document (`/.well-known/openid-configuration`) or by a shipped preset.
 *
 * Every endpoint is an absolute https URL, and so is the issuer; plain http is
 * accepted only for a loopback host (a local development provider).
 */
interface ProviderMetadataInterface
{
    /** Issuer identifier; MUST equal the `iss` claim of issued ID tokens. */
    public string $issuer { get; }

    /** Authorization endpoint (user redirect target). */
    public string $authorizationEndpoint { get; }

    /** Token endpoint (code exchange / client-credentials grants). */
    public string $tokenEndpoint { get; }

    /** JWKS endpoint for token signature keys, when published. */
    public ?string $jwksUri { get; }

    /**
     * Userinfo endpoint, when published. It is published for apps: no v1 auth
     * operation reads it.
     */
    public ?string $userinfoEndpoint { get; }
}
