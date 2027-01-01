<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Config\Exception;

use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;

/**
 * Configuration cannot be loaded or a value has the wrong type: an unreadable or non-map configuration file,
 * malformed YAML, a typed getter meeting another type, a required key missing at boot. Catch this interface:
 * config and waffle each throw their own concrete.
 */
interface InvalidConfigurationExceptionInterface extends WaffleExceptionInterface {}
