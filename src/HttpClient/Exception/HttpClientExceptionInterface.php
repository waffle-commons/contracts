<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\HttpClient\Exception;

use Psr\Http\Client\ClientExceptionInterface as PsrClientExceptionInterface;
use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;

/**
 * Marker for any failure raised by the Waffle HTTP Client subsystem.
 *
 * Extends the framework's exception root, `WaffleExceptionInterface` (so `\Throwable`), and
 * `Psr\Http\Client\ClientExceptionInterface`, so callers may catch the root, this marker or the
 * PSR-18 marker. Its sub-interfaces (`RequestExceptionInterface`, `NetworkExceptionInterface`)
 * descend from it.
 */
interface HttpClientExceptionInterface extends WaffleExceptionInterface, PsrClientExceptionInterface {}
