<?php

declare(strict_types=1);

namespace Waffle\Commons\Contracts\Service;

use ReflectionException;
use ReflectionParameter;

/**
 * The framework's reflection access to userland controllers and DTOs: attribute lookup, parameter lists and
 * instantiation by named arguments.
 *
 * Implementations MUST be stateless and side-effect free (newInstance() runs the constructor it is asked to run), so
 * they can be shared safely across FrankenPHP resident-worker requests.
 */
interface ReflectionServiceInterface
{
    /**
     * Whether the class $className carries at least one $attributeName attribute.
     *
     * @param string       $className     Any string; the result is false when it names no class.
     * @param class-string $attributeName The attribute class to look for.
     */
    public function hasAttribute(string $className, string $attributeName): bool;

    /**
     * The parameters of $method on $target, in declaration order.
     *
     * @param class-string|object $target A class name or an instance.
     * @param string              $method The method name.
     * @return list<ReflectionParameter>
     *
     * @throws ReflectionException When the class or the method does not exist.
     */
    public function getMethodParameters(string|object $target, string $method): array;

    /**
     * The constructor's parameters, in declaration order.
     *
     * @param class-string $className
     * @return list<ReflectionParameter>|null null when the class has no constructor; an empty list for a constructor
     *                                        without parameters.
     *
     * @throws ReflectionException When the class does not exist.
     */
    public function getConstructorParameters(string $className): ?array;

    /**
     * Instantiates $className, binding $namedArgs to the constructor's parameters by name; a parameter left out takes
     * its default value.
     *
     * Anything the constructor throws propagates unchanged, a validation exception raised by a property hook
     * included. So does the engine's Error when the class cannot be instantiated (an abstract class, an interface or
     * an enum) or when an argument does not bind (an unknown name, a missing required parameter, a type mismatch).
     *
     * @template T of object
     *
     * @param class-string<T>                          $className The class to instantiate.
     * @param array<string, scalar|array|object|null> $namedArgs Constructor arguments by parameter name.
     * @return T
     *
     * @throws ReflectionException When the class does not exist or its constructor is not public.
     */
    public function newInstance(string $className, array $namedArgs = []): object;
}
