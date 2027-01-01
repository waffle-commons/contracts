<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Console;

/**
 * Console-subsystem constants (RFC-012).
 *
 * Domain-specific: avoids the "god `Constant` class" pattern by keeping
 * Console identifiers next to the Console contracts they belong to.
 *
 * @internal Console's parsing and naming constants. Not covered by the BC promise (BC-POLICY.md).
 */
final class Constant
{
    /** Reserved name of the `list` built-in, which prints every registered command with its description. */
    public const string COMMAND_LIST = 'list';

    /**
     * Reserved name of the `help <command>` built-in, which prints the command's getSynopsis(), then its
     * getHelp() when not empty.
     */
    public const string COMMAND_HELP = 'help';

    /** Default application name surfaced by `getName()`. */
    public const string DEFAULT_APP_NAME = 'Waffle';

    /** Long-form option prefix on the command line (`--verbose`). */
    public const string OPTION_PREFIX_LONG = '--';

    /** Short-form option prefix on the command line (`-v`). */
    public const string OPTION_PREFIX_SHORT = '-';
}
