<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Exception\Validation;

use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;

/**
 * Marker interface for validation failures (RFC-011, Alpha 6 P1).
 *
 * Thrown when a DTO's Property Hook rejects an incoming value or when the
 * kernel's argument resolver cannot hydrate a `#[Dto]`-marked parameter
 * (missing required key, non-array body, etc.).
 *
 * Catch this interface, never a concrete class. The error renderer answers 422
 * whatever the exception code; the message and getField() are shown to the
 * client, so write them for the client.
 */
interface ValidationExceptionInterface extends WaffleExceptionInterface
{
    /**
     * Returns the offending property name, or null if the failure is not
     * tied to a single field (e.g. malformed JSON body).
     */
    public function getField(): ?string;
}
