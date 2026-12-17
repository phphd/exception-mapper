<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Class\Path\Discovery;

use PhPhD\ExceptionMapper\Linter\Class\Path\ClassPathMappingLinter;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

use function dirname;
use function rsort;

/** @internal */
#[CoversClass(ClassNameDiscovery::class)]
final class ClassNameDiscoveryUnitTest extends TestCase
{
    public function testDiscoversInstantiableClasses(): void
    {
        $discovery = new ClassNameDiscovery();

        $directory = dirname(__DIR__);

        $classNames = $discovery->discover([$directory]);
        rsort($classNames);

        self::assertSame([
            self::class,
            ClassNameDiscovery::class,
            ClassPathMappingLinter::class,
        ], $classNames);
    }
}
