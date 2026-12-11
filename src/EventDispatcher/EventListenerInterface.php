<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\EventDispatcher;

/**
 * Marks an application class as an event listener for discovery.
 *
 * Discovery instantiates only classes implementing this interface and registers
 * their `#[AsEventListener]` handlers (event-dispatcher component) with the
 * listener provider: each method that carries the attribute and, when the class
 * itself carries it, the method the attribute names, else `__invoke()`. The marker
 * declares no method; a handler's event type is its parameter type, unless the
 * attribute names the event.
 */
interface EventListenerInterface {}
