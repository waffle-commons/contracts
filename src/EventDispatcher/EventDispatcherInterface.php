<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\EventDispatcher;

use Psr\EventDispatcher\EventDispatcherInterface as PsrEventDispatcherInterface;

/**
 * The framework's PSR-14 event dispatcher, which declares the native `object`
 * return that PSR-14 states only in its docblock.
 */
interface EventDispatcherInterface extends PsrEventDispatcherInterface
{
    /**
     * Calls the provider's listeners for `$event` in order and returns the same
     * event object.
     *
     * A {@see \Psr\EventDispatcher\StoppableEventInterface} event is checked
     * before each listener: once it is stopped, no further listener runs. A
     * listener's exception propagates to the caller.
     */
    #[\Override]
    public function dispatch(object $event): object;
}
