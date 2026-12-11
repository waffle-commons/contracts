<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Console;

/**
 * Parsed command invocation surface.
 *
 * `InputInterface` is the read-only view a `CommandInterface::execute()` body uses
 * to inspect arguments (positional, named) and options (flags, key=value) supplied
 * by the user on the command line.
 *
 * Arguments are read by name once bound with withArgumentNames(), and getArguments() returns the bound map.
 * withArgumentNames() never modifies the instance: it returns a bound copy, and the framework passes a fresh
 * `InputInterface` per command invocation. The one exception, until 1.0.0-RC1 removes it, is console's deprecated
 * in-place `ArgvInput::bindArgumentNames()`.
 */
interface InputInterface
{
    /**
     * Returns the value of a named argument, or $default if absent.
     *
     * Arguments are positional values typed without a leading `-`/`--` (e.g.
     * `cache:clear production`: "production" is an argument, read by name once
     * withArgumentNames() binds it to the command's declared argument name).
     */
    public function getArgument(string $name, ?string $default = null): ?string;

    /**
     * Returns a copy whose positional values are bound, in order, to `$names` (`$names[0]` takes the first
     * positional value); a name whose position holds no value stays unbound, and getArgument() returns its
     * default for it. A later call replaces the earlier binding. Positional values beyond `$names` stay out of
     * getArguments() (getRawArguments() still lists them), and arguments the input was built with by name (a
     * programmatic input, a test double) are kept. The instance itself is unchanged.
     *
     * @param list<non-empty-string> $names The command's argument names, in positional order.
     */
    public function withArgumentNames(array $names): static;

    /**
     * Returns the option's string value, or $default when the option is absent or was given without a value
     * (a flag such as `--force`): test flags with hasOption().
     *
     * Options are typed with a leading `--` (long form) or `-` (short form):
     * `--force`, `--env=prod`, `-v`.
     */
    public function getOption(string $name, ?string $default = null): ?string;

    /**
     * Returns true when the option was supplied on the command line, even if
     * its value is empty. Distinguishes between `--foo=` and "not provided".
     */
    public function hasOption(string $name): bool;

    /**
     * The bound arguments, keyed by argument name (see withArgumentNames()).
     *
     * @return array<string, string>
     */
    public function getArguments(): array;

    /**
     * Every option given, keyed by option name: an option given with a value maps to that value, and a flag
     * given without a value maps to true.
     *
     * @return array<string, string|true>
     */
    public function getOptions(): array;

    /**
     * Raw, unparsed argv (excluding the command name itself) — useful when
     * a command needs to forward args verbatim to a subprocess.
     *
     * @return list<string>
     */
    public function getRawArguments(): array;
}
