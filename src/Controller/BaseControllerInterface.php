<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Controller;

/**
 * A former marker for controller classes. No dispatcher, router or security check reads it.
 *
 * @deprecated since 0.1.0-beta8: an empty marker nothing reads; use the #[Route] attribute
 *             (Routing\Attribute\Route), by which routing discovers a controller; removed in 1.0.0-RC1.
 */
interface BaseControllerInterface {}
