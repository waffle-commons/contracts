<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Console;

use Waffle\Commons\Contracts\Console\Exception\ConsoleExceptionInterface;
use Waffle\Commons\Contracts\Console\Exception\InvalidArgumentExceptionInterface;

/**
 * Contract for a single Console command (RFC-012).
 *
 * Implementations MUST be stateless across invocations (FrankenPHP worker rule)
 * and receive their dependencies through the constructor — never via a static
 * Container accessor.
 */
interface CommandInterface
{
    /**
     * Canonical command name including namespace, e.g. "cache:clear",
     * "route:list", "security:audit".
     */
    public function getName(): string;

    /**
     * Short one-line description shown in `list` output.
     */
    public function getDescription(): string;

    /**
     * Multi-line help block that the reserved `help <command>` built-in prints after getSynopsis(). May be empty
     * when the description is self-explanatory: the built-in then prints the synopsis alone.
     */
    public function getHelp(): string;

    /**
     * Single-line usage hint, e.g. "cache:clear [--force] [<environment>]", printed first by the reserved
     * `help <command>` built-in.
     */
    public function getSynopsis(): string;

    /**
     * Executes the command. Implementations MUST return a process exit code:
     * `0` for success, non-zero for failure. The `ExitCode` enum carries
     * named values for common cases.
     *
     * @throws InvalidArgumentExceptionInterface Malformed or missing input, which the application answers with
     *                                           ExitCode::USAGE (64) and one stderr line.
     * @throws ConsoleExceptionInterface         A failure the command reports. Any exception escaping execute(),
     *                                           other than InvalidArgumentExceptionInterface, is answered with
     *                                           ExitCode::FAILURE (1) and one stderr line.
     */
    public function execute(InputInterface $input, OutputInterface $output): int;
}
