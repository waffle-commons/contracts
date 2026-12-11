<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Reactive\Attribute;

use Attribute;

/**
 * Marks a mutable DTO/Entity property whose changes are broadcast in real time
 * (REACTIVE-01).
 *
 * A property carrying this attribute uses a PHP 8.5 `set` write-hook to enqueue a
 * {@see \Waffle\Commons\Contracts\Reactive\MutationRecord} into the request-scoped
 * broadcast buffer — performing NO I/O in the hook itself. A finish-request
 * listener drains the buffer and pushes the serialized mutations over the
 * configured transport (SSE / Mercure) after the response cycle.
 *
 * Because hooked properties cannot be `readonly` in PHP 8.5, this attribute
 * applies only to mutable-state DTOs (`final class` + `public private(set)`),
 * never to `final readonly` value objects.
 *
 * @deprecated since 0.1.0-beta8: SPK-02's no-go verdict of 2026-12-05, a hub-tested design returns in 1.1; use an
 *             explicit event dispatched through the PSR-14 dispatcher; removed in 1.0.0-RC1.
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
final readonly class Broadcast
{
    /**
     * @param string $channel Logical channel the mutation is published on
     *                        (e.g. `orders`, `user.42`).
     */
    public function __construct(
        public string $channel,
    ) {}
}
