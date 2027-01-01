<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Enum;

use Waffle\Commons\Contracts\Constant\Constant;

/**
 * Whether the configuration boots in failsafe mode.
 *
 * ENABLED makes the configuration skip the application's configuration files and load minimal built-in defaults:
 * the recovery path the template apps take outside production when the configuration cannot be loaded. DISABLED is
 * the normal boot. The case values are Constant::ENABLED and Constant::DISABLED.
 *
 * A closed set: no case is added in 1.x (BC-POLICY.md), so a match on it may be exhaustive.
 */
enum Failsafe: string
{
    case ENABLED = Constant::ENABLED;
    case DISABLED = Constant::DISABLED;
}
