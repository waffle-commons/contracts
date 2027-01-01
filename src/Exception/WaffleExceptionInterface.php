<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Exception;

use Throwable;

/**
 * The root of the framework's exception hierarchy.
 *
 * Every exception interface in contracts extends it, directly or through the
 * root marker of its domain, so `catch (WaffleExceptionInterface)` catches every
 * failure a contracts marker describes. It declares nothing beyond
 * {@see Throwable}, so implementing it adds no method.
 *
 * Catch the domain marker when a failure needs its own handling, and this root
 * to handle every framework failure alike. Every exception a component throws
 * implements a contracts marker, except the PHP and PSR built-ins a component
 * throws for a caller error or because a PSR requires them, which this root
 * does not catch.
 */
interface WaffleExceptionInterface extends Throwable {}
