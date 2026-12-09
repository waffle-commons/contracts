<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Console\Exception;

use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;

/**
 * Marker interface for any failure raised by the Console subsystem.
 *
 * Console's ConsoleApplication::run() answers a failure with one stderr line and a non-zero exit code:
 * ExitCode::USAGE (64) for an unknown command (CommandNotFoundExceptionInterface) and for
 * InvalidArgumentExceptionInterface, ExitCode::FAILURE (1) for any other exception escaping a command.
 * Implement this marker so callers can catch every console failure with one type.
 */
interface ConsoleExceptionInterface extends WaffleExceptionInterface {}
