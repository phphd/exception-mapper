<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Symfony\Validator\Tests;

use InvalidArgumentException;
use PhPhD\ExceptionMapper\Blueprint;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Eager\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\PublicServiceCompilerPass;
use PhPhD\ExceptionMapper\Object as _Object;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Exception\PropertyExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Exception\Tests\Trait\AssertPropertyCompilationFailedOn;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Symfony\Validator\Tests\Stub\DeleteUserAccountCommand;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Symfony\Validator\ValidationFailedExceptionMatchConditionCompiler;
use PhPhD\ExceptionMapper\Tests\Probe\ProbeSet;
use PhPhD\ExceptionMapper\Tests\Trait\CatchException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

/** @internal */
#[CoversClass(Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerDecoratorHandle::class)]
#[CoversClass(Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerReferenceHandle::class)]
#[CoversClass(Blueprint\Compiler\Deriver\Handle\ExceptionMappingTargetCompilerHandle::class)]
#[CoversFunction('PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\decorator')]
#[CoversFunction('PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\reference')]
#[CoversFunction('PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\target')]
#[CoversClass(Blueprint\Compiler\Decorator\DecoratorStackExceptionMappingCompilerDeriver::class)]
#[CoversClass(Blueprint\Compiler\Decorator\DecoratorStackCompilerHandleDeriver::class)]
#[CoversClass(Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecorator::class)]
#[CoversClass(Blueprint\Compiler\FaultTolerant\FaultTolerantExceptionMappingCompiler::class)]
#[CoversMethod(Blueprint\Compiler\ExceptionWrapping\ExceptionMappingPrintCompilationFailedException::class, 'getRootException')]
#[CoversClass(Blueprint\Compiler\ExceptionWrapping\ExceptionWrappingExceptionMappingCompiler::class)]
#[CoversClass(Blueprint\Compiler\Eager\EagerExceptionMappingCompiler::class)]
#[CoversClass(_Object\Property\Blueprint\Compiler\PropertyExceptionMappingCompiler::class)]
#[CoversClass(_Object\Property\Blueprint\Compiler\Exception\PropertyExceptionMappingPrintCompilationFailedException::class)]
#[CoversClass(_Object\Property\Blueprint\Compiler\Eager\EagerPropertyExceptionMappingCompilerDeriver::class)]
#[CoversClass(_Object\Property\Catch_\Blueprint\Compiler\Eager\EagerCatchExceptionMappingCompilerDeriver::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\Qualified\Symfony\Validator\ValidationFailedExceptionMatchConditionCompiler::class)]
final class ValidationFailedExceptionMatchConditionCompilerUnitTest extends TestCase
{
    use CatchException;
    use AssertPropertyCompilationFailedOn;

    private const PROBED_CLASSES = [
        DeleteUserAccountCommand::class,
    ];

    /** @var ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint> */
    private ExceptionMappingCompiler $compiler;

    protected function setUp(): void
    {
        parent::setUp();

        $container = (new PhdExceptionMapperExtension())->getContainer([
            'kernel.environment' => 'test',
            'kernel.build_dir' => __DIR__.'/var',
        ]);

        $container->addCompilerPass(new PublicServiceCompilerPass(EagerExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>'));

        $container->compile();

        /** @var ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint> $compiler */
        $compiler = $container->get(EagerExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>');
        $this->compiler = $compiler;
    }

    #[DataProvider('nonValidationFailedExceptionClassDataProvider')]
    public function testThrowsWhenMatchConditionUsesNonValidationFailedExceptionClass(ReflectionProperty $property): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(ValidationFailedExceptionMatchConditionCompiler::EXCEPTION_TYPE_GUARANTEE_MESSAGE);

        $compilationException = self::catchException(
            fn(): ?ExceptionMatcherBlueprint => $this->compiler->compile($property),
            PropertyExceptionMappingPrintCompilationFailedException::class,
        );

        self::assertPropertyCompilationFailedOn($property, $compilationException);

        throw $compilationException->getRootException();
    }

    /** @return iterable<string,array{ReflectionProperty}> */
    public static function nonValidationFailedExceptionClassDataProvider(): iterable
    {
        return self::probes()->of(ValidatedValueConditionRule::NonValidationFailedExceptionClassThrows);
    }

    private static function probes(): ProbeSet
    {
        return new ProbeSet(self::PROBED_CLASSES);
    }
}
