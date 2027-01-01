<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Constant;

/**
 * The string keys and values every component spells the same way.
 *
 * - Environment: the variable names APP_ENV and APP_DEBUG, and the environment names ENV_DEV, ENV_TEST,
 *   ENV_STAGING and ENV_PROD.
 * - Routing request attributes: the keys under which the routing middleware publishes the matched route on the
 *   PSR-7 request (ATTR_CLASSNAME, ATTR_METHOD, ATTR_PARAMS, ATTR_ARGUMENTS, ATTR_PATH and ATTR_NAME), and the
 *   bases they are built from. Read them with `$request->getAttribute(Constant::ATTR_PARAMS)`, never a literal.
 * - Failsafe values: ENABLED and DISABLED, the backing values of {@see \Waffle\Commons\Contracts\Enum\Failsafe}.
 *
 * Members marked `@internal` are literals shared by framework components, outside the BC promise (BC-POLICY.md).
 * Members carrying `#[\Deprecated]` are read by nothing and are removed in 1.0.0-RC1.
 */
final class Constant
{
    // Environment: variable names, then the environment names.
    public const string APP_ENV = 'APP_ENV';
    public const string APP_DEBUG = 'APP_DEBUG';
    public const string ENV_DEV = 'dev';
    public const string ENV_TEST = 'test';
    public const string ENV_STAGING = 'staging';
    public const string ENV_PROD = 'prod';

    // Routing request attributes, each the underscore-prefixed form of its base.

    /** The matched controller's class name. */
    public const string ATTR_CLASSNAME = '_' . self::CLASSNAME;
    public const string CLASSNAME = 'classname';

    /** The matched controller method's name. */
    public const string ATTR_METHOD = '_' . self::METHOD;
    public const string METHOD = 'method';

    /** The matched route's placeholder values, by placeholder name. */
    public const string ATTR_PARAMS = '_' . self::PARAMS;
    public const string PARAMS = 'params';

    /** The matched route's argument table (`MatchedRoute::$arguments`). */
    public const string ATTR_ARGUMENTS = '_' . self::ARGUMENTS;
    public const string ARGUMENTS = 'arguments';

    /** The matched route's path pattern, such as `/users/{id}` (`MatchedRoute::$path`). */
    public const string ATTR_PATH = '_' . self::PATH;
    public const string PATH = 'path';

    /** The matched route's name (`MatchedRoute::$name`). */
    public const string ATTR_NAME = '_' . self::NAME;
    public const string NAME = 'name';

    // Failsafe values: the backing values of Enum\Failsafe.
    public const string ENABLED = 'enabled';
    public const string DISABLED = 'disabled';

    // Framework literals: file-system and reflection names, shared by framework components only.

    /** @internal A directory listing's current-directory entry; outside the BC promise (BC-POLICY.md). */
    public const string CURRENT_DIR = '.';

    /** @internal A directory listing's parent-directory entry; outside the BC promise (BC-POLICY.md). */
    public const string PREVIOUS_DIR = '..';

    /** @internal The PHP source file extension; outside the BC promise (BC-POLICY.md). */
    public const string PHPEXT = '.php';

    /** @internal The empty string; outside the BC promise (BC-POLICY.md). */
    public const string EMPTY_STRING = '';

    /** @internal The separator of security's audit messages; outside the BC promise (BC-POLICY.md). */
    public const string ARRAY_SEPARATOR_ALL = ' & ';

    /** @internal A reflection type name read by security's level rules; outside the BC promise (BC-POLICY.md). */
    public const string TYPE_MIXED = 'mixed';

    /** @internal A reflection type name read by security's level rules; outside the BC promise (BC-POLICY.md). */
    public const string TYPE_VOID = 'void';

    // Deprecated in 0.1.0-beta8, removed in 1.0.0-RC1: read by nothing.

    #[\Deprecated(message: 'Unused; nothing applies this default: use ENV_PROD.', since: '0.1.0-beta8')]
    public const string ENV_DEFAULT = self::ENV_PROD;

    #[\Deprecated(message: 'Unused; "exception" is not an environment any component accepts.', since: '0.1.0-beta8')]
    public const string ENV_EXCEPTION = 'exception';

    #[\Deprecated(message: 'Unused; nothing applies this default: use Failsafe::DISABLED.', since: '0.1.0-beta8')]
    public const string FAILSAFE_DEFAULT = self::DISABLED;

    #[\Deprecated(message: 'Unused; a generic literal with no contract meaning.', since: '0.1.0-beta8')]
    public const string QUESTIONMARK = '?';

    #[\Deprecated(message: 'Unused; a demo payload with no contract meaning.', since: '0.1.0-beta8')]
    public const array DEFAULT_DATA = [
        'message' => 'Welcome to Waffle!',
    ];

    #[\Deprecated(message: 'Unused; a generic literal with no contract meaning.', since: '0.1.0-beta8')]
    public const string DEFAULT = 'default';

    #[\Deprecated(message: 'Unused; a generic literal with no contract meaning.', since: '0.1.0-beta8')]
    public const string WEB = 'web';

    #[\Deprecated(message: 'Unused; nothing publishes "_controller": use ATTR_CLASSNAME.', since: '0.1.0-beta8')]
    public const string CONTROLLER = 'controller';

    /** The value of `'_' . CONTROLLER`, written out so that reading it does not read a deprecated constant. */
    #[\Deprecated(message: 'Unused; nothing publishes "_controller": use ATTR_CLASSNAME.', since: '0.1.0-beta8')]
    public const string ATTR_CONTROLLER = '_controller';

    #[\Deprecated(message: 'Use Waffle\\Commons\\Contracts\\Routing\\Constant.', since: '0.1.0-beta8')]
    public const string METHOD_GET = 'GET';

    #[\Deprecated(message: 'Use Waffle\\Commons\\Contracts\\Routing\\Constant.', since: '0.1.0-beta8')]
    public const string METHOD_POST = 'POST';

    #[\Deprecated(message: 'Unused; a generic literal with no contract meaning.', since: '0.1.0-beta8')]
    public const string REQUEST_URI = 'REQUEST_URI';

    #[\Deprecated(message: 'Unused; a generic literal with no contract meaning.', since: '0.1.0-beta8')]
    public const string TYPE_STRING = 'string';

    #[\Deprecated(message: 'Unused; a generic literal with no contract meaning.', since: '0.1.0-beta8')]
    public const string TYPE_INT = 'int';

    #[\Deprecated(message: 'Unused; a generic literal with no contract meaning.', since: '0.1.0-beta8')]
    public const string DS_STORE = '.DS_Store';

    #[\Deprecated(
        message: 'Unused; the security level is the int config key waffle.security.level.',
        since: '0.1.0-beta8',
    )]
    public const int SECURITY_LEVEL0 = 0;

    #[\Deprecated(
        message: 'Unused; the security level is the int config key waffle.security.level.',
        since: '0.1.0-beta8',
    )]
    public const int SECURITY_LEVEL1 = 1;

    #[\Deprecated(
        message: 'Unused; the security level is the int config key waffle.security.level.',
        since: '0.1.0-beta8',
    )]
    public const int SECURITY_LEVEL2 = 2;

    #[\Deprecated(
        message: 'Unused; the security level is the int config key waffle.security.level.',
        since: '0.1.0-beta8',
    )]
    public const int SECURITY_LEVEL3 = 3;

    #[\Deprecated(
        message: 'Unused; the security level is the int config key waffle.security.level.',
        since: '0.1.0-beta8',
    )]
    public const int SECURITY_LEVEL4 = 4;

    #[\Deprecated(
        message: 'Unused; the security level is the int config key waffle.security.level.',
        since: '0.1.0-beta8',
    )]
    public const int SECURITY_LEVEL5 = 5;

    #[\Deprecated(
        message: 'Unused; the security level is the int config key waffle.security.level.',
        since: '0.1.0-beta8',
    )]
    public const int SECURITY_LEVEL6 = 6;

    #[\Deprecated(
        message: 'Unused; the security level is the int config key waffle.security.level.',
        since: '0.1.0-beta8',
    )]
    public const int SECURITY_LEVEL7 = 7;

    #[\Deprecated(
        message: 'Unused; the security level is the int config key waffle.security.level.',
        since: '0.1.0-beta8',
    )]
    public const int SECURITY_LEVEL8 = 8;

    #[\Deprecated(
        message: 'Unused; the security level is the int config key waffle.security.level.',
        since: '0.1.0-beta8',
    )]
    public const int SECURITY_LEVEL9 = 9;

    #[\Deprecated(
        message: 'Unused; the security level is the int config key waffle.security.level.',
        since: '0.1.0-beta8',
    )]
    public const int SECURITY_LEVEL10 = 10;
}
