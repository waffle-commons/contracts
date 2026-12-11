<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Container;

/**
 * A container the AOT compiler can read: it exposes the class names it was asked to autowire.
 *
 * @internal Build-time seam between a container and the AOT compiler (RFC-019, container:compile). Not covered by
 *           the BC promise (BC-POLICY.md).
 */
interface CompilableContainerInterface extends ContainerInterface
{
    /**
     * The registered ids whose definition is a class name, mapped to that class name; Closure factories and
     * pre-built instances are left out (the compiler passes them through).
     *
     * Reading has no side effect, before or after the container locks.
     *
     * @return array<string, string>
     */
    public function classDefinitions(): array;
}
