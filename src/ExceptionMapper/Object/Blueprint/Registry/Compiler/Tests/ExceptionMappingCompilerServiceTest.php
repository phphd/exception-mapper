<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\Tests;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionWrappingExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerant\FaultTolerantExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Connector;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\BundleTestCase;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\Trait\AssertLazyService;
use PhPhD\ExceptionMapper\Object as _Object;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\ObjectExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\PropertyExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\Compiler\CascadePropertyExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\CatchExceptionMappingCompiler;
use PHPUnit\Framework\Attributes\CoversClass;
use ReflectionClass;
use Symfony\Component\HttpKernel\KernelInterface;

/** @internal */
#[CoversClass(Connector\Symfony\PhdExceptionMapperBundle::class)]
#[CoversClass(Connector\Symfony\PhdExceptionMapperExtension::class)]
#[CoversClass(_Object\Blueprint\Registry\Compiler\ObjectExceptionMappingCompiler::class)]
#[CoversClass(_Object\Property\Blueprint\Compiler\PropertyExceptionMappingCompiler::class)]
#[CoversClass(_Object\Property\Cascade\Blueprint\Compiler\CascadePropertyExceptionMappingCompiler::class)]
#[CoversClass(_Object\Property\Catch_\Blueprint\Compiler\CatchExceptionMappingCompiler::class)]
final class ExceptionMappingCompilerServiceTest extends BundleTestCase
{
    use AssertLazyService;

    private const KERNEL_OPTIONS = [
        'debug' => false,
    ];

    /** @param array<array-key,mixed> $options */
    protected static function createKernel(array $options = []): KernelInterface
    {
        return parent::createKernel(self::KERNEL_OPTIONS + $options);
    }

    public function testExceptionMappingCompilerService(): void
    {
        $objectCompiler = self::getContainer()->get(ExceptionMappingCompiler::class.'<'.ReflectionClass::class.','.ObjectExceptionMatcherBlueprint::class.'>');

        self::assertObjectCompiler($objectCompiler);
    }

    private static function assertObjectCompiler(mixed $compiler): void
    {
        self::assertInstanceOf(FaultTolerantExceptionMappingCompiler::class, $compiler);

        $exceptionWrapper = $compiler->compiler;
        self::assertInstanceOf(ExceptionWrappingExceptionMappingCompiler::class, $exceptionWrapper);

        $objectCompiler = $exceptionWrapper->compiler;
        self::assertInstanceOf(ObjectExceptionMappingCompiler::class, $objectCompiler);

        self::assertPropertyCompiler(self::assertLegacyLazyService($objectCompiler->propertyCompiler));
        self::assertCascadePropertyCompiler(self::assertLegacyLazyService($objectCompiler->cascadePropertyCompiler));
    }

    private static function assertPropertyCompiler(object $compiler): void
    {
        self::assertInstanceOf(FaultTolerantExceptionMappingCompiler::class, $compiler);

        $exceptionWrapper = $compiler->compiler;
        self::assertInstanceOf(ExceptionWrappingExceptionMappingCompiler::class, $exceptionWrapper);

        $propertyCompiler = $exceptionWrapper->compiler;
        self::assertInstanceOf(PropertyExceptionMappingCompiler::class, $propertyCompiler);

        self::assertCatchCompiler($propertyCompiler->catchCompiler);
    }

    private static function assertCatchCompiler(object $compiler): void
    {
        self::assertInstanceOf(FaultTolerantExceptionMappingCompiler::class, $compiler);

        $exceptionWrapper = $compiler->compiler;
        self::assertInstanceOf(ExceptionWrappingExceptionMappingCompiler::class, $exceptionWrapper);

        $catchCompiler = $exceptionWrapper->compiler;
        self::assertInstanceOf(CatchExceptionMappingCompiler::class, $catchCompiler);
    }

    private static function assertCascadePropertyCompiler(object $compiler): void
    {
        self::assertInstanceOf(FaultTolerantExceptionMappingCompiler::class, $compiler);

        $exceptionWrapper = $compiler->compiler;
        self::assertInstanceOf(ExceptionWrappingExceptionMappingCompiler::class, $exceptionWrapper);

        $cascadePropertyCompiler = $exceptionWrapper->compiler;
        self::assertInstanceOf(CascadePropertyExceptionMappingCompiler::class, $cascadePropertyCompiler);
    }
}
