<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Controller;

use ReflectionClass;
use Waffle\Commons\Contracts\Controller\BaseControllerInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

final class BaseControllerInterfaceTest extends AbstractTestCase
{
    public function testTheMarkerIsDeprecatedForRemovalAtRc1(): void
    {
        // An interface cannot carry #[\Deprecated] (a fatal error): the docblock is the marker RC1 removes it by.
        $docComment = (string) new ReflectionClass(BaseControllerInterface::class)->getDocComment();

        static::assertStringContainsString('@deprecated since 0.1.0-beta8', $docComment);
        static::assertStringContainsString('removed in 1.0.0-RC1', $docComment);
    }
}
