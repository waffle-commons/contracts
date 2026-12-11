<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Runtime;

use Closure;
use Waffle\Commons\Contracts\Exception\Validation\ValidationExceptionInterface;

/**
 * Contract for running an external audit script and streaming its output.
 *
 * Abstracts OS-level process execution behind a contract so the console command
 * layer depends only on `waffle-commons/contracts` (never a concrete engine),
 * exactly like {@see \Waffle\Commons\Contracts\Data\Migration\MigrationRunnerInterface}.
 * The concrete adapter lives in the `waffle-commons/runtime` component and is
 * injected by the application's `bin/waffle`.
 *
 * Implementations MUST:
 *  - start the script in argv form, never through a shell command string: an
 *    implementation may hand it to its interpreter (runtime's adapter runs
 *    `bash <script>`), but no argument is ever interpolated into a command line
 *    (no injection surface);
 *  - invoke `$onLine` once per complete output line, with `$isError = true` for
 *    stderr lines so callers can mirror the stream's severity;
 *  - never run during an HTTP request — this is an explicit CLI-only path.
 */
interface AuditRunnerInterface
{
    /**
     * Run `$scriptPath` (with `$arguments`) in `$workingDirectory`, streaming each
     * complete output line to `$onLine` as it is produced.
     *
     * Preconditions: `$scriptPath` names a readable script the implementation can run with its interpreter, and
     * `$workingDirectory` an existing directory.
     *
     * A process failure never throws. A script that cannot be started (a missing working directory included), or
     * a run stopped at the implementation's deadline, is reported as an error line through `$onLine` and a
     * non-zero return: 127 and 124, the shell convention.
     *
     * @param list<string> $arguments Flags forwarded verbatim to the script (e.g. ['--local', '--silent']).
     * @param Closure(string $line, bool $isError): void $onLine Invoked once per output line.
     *
     * @return int The script's exit code (0 = success / audit passed); 127 when the script could not be started,
     *             124 when it was stopped at the deadline. Any other non-zero code is the script's own or its
     *             interpreter's (bash returns 126 for a script it cannot read).
     *
     * @throws ValidationExceptionInterface When `$scriptPath` is blank.
     */
    public function run(string $scriptPath, string $workingDirectory, array $arguments, Closure $onLine): int;
}
