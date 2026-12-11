<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\Tests;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionWrappingExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\BundleTestCase;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\ObjectExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\PropertyExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\Compiler\CascadePropertyExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\CatchExceptionMappingCompiler;
use ReflectionClass;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\VarExporter\LazyObjectInterface;

/**
 * @covers \PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperBundle
 * @covers \PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension
 * @covers \PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\ObjectExceptionMappingCompiler
 * @covers \PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\PropertyExceptionMappingCompiler
 * @covers \PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\Compiler\CascadePropertyExceptionMappingCompiler
 * @covers \PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\CatchExceptionMappingCompiler
 *
 * @internal
 */
final class ExceptionMappingCompilerServiceTest extends BundleTestCase
{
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

        self::assertPropertyCompiler(self::lazy($objectCompiler->propertyCompiler));
        self::assertCascadePropertyCompiler(self::lazy($objectCompiler->cascadePropertyCompiler));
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

    private static function lazy(object $service): object
    {
        if (PhdExceptionMapperExtension::nativeProxiesAreSupported()) {
            return $service;
        }

        self::assertInstanceOf(LazyObjectInterface::class, $service);
        self::assertFalse($service->isLazyObjectInitialized());

        return $service->initializeLazyObject();
    }
}
