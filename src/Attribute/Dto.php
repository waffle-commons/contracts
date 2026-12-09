<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Attribute;

use Attribute;

/**
 * Marks a class as a Data Transfer Object, built through its constructor.
 *
 * #[Dto] drives three things:
 * - controller argument hydration: the kernel's argument resolver builds a controller parameter typed with a #[Dto]
 *   class from the PSR-7 parsed body, through the constructor (RFC-011);
 * - the compiled serializer: serializer:compile generates a normalizer for every #[Dto] class (API-02);
 * - the OpenAPI schema: openapi:generate describes a #[Dto] request or response body (API-01).
 *
 * The serializer and the OpenAPI generator read the DTO's shape through utils' build-time DTO-shape reader, so the
 * spec and the serializer agree; an enum carrying #[Dto] is not a DTO, and that reader skips it. PHP 8.5 property
 * hooks inside the DTO are responsible for validation: the resolver itself holds no validation logic.
 */
#[Attribute(Attribute::TARGET_CLASS)]
final readonly class Dto {}
