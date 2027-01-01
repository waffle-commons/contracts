<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Container\Exception;

use Psr\Container\NotFoundExceptionInterface as PsrNotFoundExceptionInterface;

/**
 * No entry is registered under the id, and the id names no autowirable class.
 *
 * It is a ContainerExceptionInterface, so a catch on the container's failures takes it too, and PSR-11's
 * NotFoundExceptionInterface, for PSR-11 callers.
 */
interface NotFoundExceptionInterface extends ContainerExceptionInterface, PsrNotFoundExceptionInterface {}
