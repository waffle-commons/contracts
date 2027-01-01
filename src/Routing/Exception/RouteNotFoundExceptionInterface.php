<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Routing\Exception;

use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;

/**
 * Marker interface for routing's "no match" condition: no route matches the request path (a 404).
 *
 * It extends the exception root, {@see WaffleExceptionInterface}, like its sibling
 * {@see MethodNotAllowedExceptionInterface}; both are Throwables, so each is a valid catch target. Catch this
 * interface, never a concrete class.
 */
interface RouteNotFoundExceptionInterface extends WaffleExceptionInterface {}
