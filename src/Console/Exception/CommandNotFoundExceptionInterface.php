<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Console\Exception;

/**
 * Thrown when a requested command name resolves to no registered command (console's ConsoleApplication::find()
 * and run()). When the name requested at dispatch is not found, the application answers with a usage error:
 * ExitCode::USAGE (64) and one stderr line. One that escapes a command's own execute() is that command's
 * failure, answered with ExitCode::FAILURE (1) as CommandInterface::execute() states.
 */
interface CommandNotFoundExceptionInterface extends ConsoleExceptionInterface
{
    /** The command name that was requested but could not be resolved. */
    public function getRequestedCommand(): string;
}
