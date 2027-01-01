<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Exception;

use FilesystemIterator;
use PHPUnit\Framework\Attributes\CoversNothing;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;
use Waffle\Commons\Contracts\Data\Exception\DatabaseExceptionInterface;
use Waffle\Commons\Contracts\Exception\Validation\ValidationExceptionInterface;
use Waffle\Commons\Contracts\Exception\WaffleExceptionInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

/**
 * One root for the exception hierarchy: every exception interface in contracts extends WaffleExceptionInterface,
 * directly or through its domain's root marker, so a catch on the root sees every framework failure.
 */
#[CoversNothing]
final class WaffleExceptionInterfaceTest extends AbstractTestCase
{
    private const string NAMESPACE_PREFIX = 'Waffle\\Commons\\Contracts\\';

    private const string MARKER_SUFFIX = 'ExceptionInterface.php';

    public function testTheValidationMarkerIsAFrameworkFailure(): void
    {
        static::assertTrue(is_subclass_of(ValidationExceptionInterface::class, WaffleExceptionInterface::class));
    }

    public function testEveryContractsExceptionInterfaceExtendsTheRoot(): void
    {
        $scanned = self::exceptionInterfaces();
        $offenders = [];
        foreach ($scanned as $interface) {
            if (!interface_exists($interface)) {
                $offenders[] = $interface . ' (no such interface)';
                continue;
            }

            if (!is_subclass_of($interface, WaffleExceptionInterface::class)) {
                $offenders[] = $interface;
            }
        }

        static::assertContains(ValidationExceptionInterface::class, $scanned, 'The scan must reach nested namespaces.');
        static::assertContains(DatabaseExceptionInterface::class, $scanned, 'The scan must reach every namespace.');
        static::assertSame([], $offenders);
    }

    /**
     * The interface each `*ExceptionInterface.php` file under `src/` declares, the root excepted.
     *
     * @return list<string>
     */
    private static function exceptionInterfaces(): array
    {
        $source = dirname(__DIR__, 3) . '/src';
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS));

        $interfaces = [];
        foreach ($files as $file) {
            if (!$file instanceof SplFileInfo || !str_ends_with($file->getFilename(), self::MARKER_SUFFIX)) {
                continue;
            }

            $relative = substr($file->getPathname(), strlen($source) + 1, -strlen('.php'));
            $interface = self::NAMESPACE_PREFIX . str_replace('/', '\\', $relative);
            if ($interface === WaffleExceptionInterface::class) {
                continue;
            }

            $interfaces[] = $interface;
        }

        sort($interfaces);

        return $interfaces;
    }
}
