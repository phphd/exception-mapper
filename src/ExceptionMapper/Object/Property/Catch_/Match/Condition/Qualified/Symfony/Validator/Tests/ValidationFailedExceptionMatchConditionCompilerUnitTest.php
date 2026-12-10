<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Symfony\Validator\Tests;

use InvalidArgumentException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\PublicServiceCompilerPass;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Exception\PropertyExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Exception\Tests\Trait\AssertPropertyCompilationFailedOn;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Symfony\Validator\Tests\Stub\DeleteUserAccountCommand;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Symfony\Validator\ValidationFailedExceptionMatchConditionCompiler;
use PhPhD\ExceptionMapper\Tests\Probe\ProbeSet;
use PhPhD\ExceptionMapper\Tests\Trait\CatchException;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

/**
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerDecoratorHandle
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerReferenceHandle
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingTargetCompilerHandle
 * @covers ::PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\decorator
 * @covers ::PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\reference
 * @covers ::PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\target
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\DecoratorStackExceptionMappingCompilerDeriver
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\DecoratorStackCompilerHandleDeriver
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecorator
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionMappingPrintCompilationFailedException::getRootException
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionWrappingExceptionMappingCompiler
 * @covers \PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\PropertyExceptionMappingCompiler
 * @covers \PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Exception\PropertyExceptionMappingPrintCompilationFailedException
 * @covers \PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Eager\PropertyEagerExceptionMappingCompiler
 * @covers \PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Eager\PropertyEagerExceptionMappingCompilerDeriver
 * @covers \PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Eager\CatchEagerExceptionMappingCompiler
 * @covers \PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Eager\CatchEagerExceptionMappingCompilerDeriver
 * @covers \PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Symfony\Validator\ValidationFailedExceptionMatchConditionCompiler
 *
 * @internal
 */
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

    /** @dataProvider nonValidationFailedExceptionClassDataProvider */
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
