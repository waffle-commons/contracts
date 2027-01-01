<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Container\Exception;

use Psr\Container\ContainerExceptionInterface as PsrContainerExceptionInterface;
use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;

/**
 * A container failed to build or register an entry.
 *
 * Catch this interface (or PSR-11's), never a component's concrete: container, waffle and security each throw their
 * own. A NotFoundExceptionInterface is one too, so one catch takes both failures.
 */
interface ContainerExceptionInterface extends PsrContainerExceptionInterface, WaffleExceptionInterface {}
