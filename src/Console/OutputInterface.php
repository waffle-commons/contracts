<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Console;

use Waffle\Commons\Contracts\Console\Enum\Verbosity;

/**
 * Stdout/Stderr abstraction with per-message verbosity gating (RFC-012 §4).
 *
 * Implementations MUST:
 *  - Route `write()` / `writeLine()` to STDOUT (or an equivalent injected stream).
 *  - Route `writeError()` unconditionally to STDERR — error messages MUST NOT be
 *    silenced by verbosity, since they signal failures that CI/CD pipelines
 *    branch on.
 *  - Honor `$threshold`: emit only when `getVerbosity()->permits($threshold)` is true.
 */
interface OutputInterface
{
    /**
     * Writes `$message` as is, without a newline, when `getVerbosity()->permits($threshold)`; otherwise writes
     * nothing.
     */
    public function write(string $message, Verbosity $threshold = Verbosity::NORMAL): void;

    /**
     * Writes `$message` followed by PHP_EOL, when `getVerbosity()->permits($threshold)`; otherwise writes nothing.
     */
    public function writeLine(string $message, Verbosity $threshold = Verbosity::NORMAL): void;

    /**
     * Writes `$message` followed by PHP_EOL to the error stream at every verbosity, QUIET included. Used for
     * failure messages, deprecation warnings, and diagnostic output that CI must surface.
     */
    public function writeError(string $message): void;

    /** Returns the level that `write()` and `writeLine()` are gated by. */
    public function getVerbosity(): Verbosity;

    /**
     * Sets the level later writes are gated by; the application sets it once from `--quiet`/`-v`/`-vv`/`-vvv`
     * before execute().
     */
    public function setVerbosity(Verbosity $level): void;
}
