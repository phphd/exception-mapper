<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\Tests;

use InvalidArgumentException;
use LogicException;
use PhPhD\ExceptionMapper\Blueprint;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Eager\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\PublicServiceCompilerPass;
use PhPhD\ExceptionMapper\Object as _Object;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Exception\PropertyExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Exception\Tests\Trait\AssertPropertyCompilationFailedOn;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\EnumValueMatchConditionCompiler;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\Tests\Stub\Issue\DeliveryIssue;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\Tests\Stub\Method\DeliveryMethod;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\Tests\Stub\ReportDeliveryIssueCommand;
use PhPhD\ExceptionMapper\Tests\Trait\CatchException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

use function sprintf;
use function var_export;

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
#[CoversClass(_Object\Property\Type\PropertyType::class)]
#[CoversClass(_Object\Property\Type\Specification\IntType::class)]
#[CoversClass(_Object\Property\Blueprint\Compiler\PropertyExceptionMappingCompiler::class)]
#[CoversClass(_Object\Property\Blueprint\Compiler\Exception\PropertyExceptionMappingPrintCompilationFailedException::class)]
#[CoversClass(_Object\Property\Blueprint\Compiler\Eager\EagerPropertyExceptionMappingCompilerDeriver::class)]
#[CoversClass(_Object\Property\Catch_\Blueprint\Compiler\Eager\EagerCatchExceptionMappingCompilerDeriver::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\EnumValueMatchConditionCompiler::class)]
final class EnumValueMatchConditionCompilerUnitTest extends TestCase
{
    use CatchException;
    use AssertPropertyCompilationFailedOn;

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

    public function testThrowsWhenMatchConditionUsesNonValueErrorExceptionClass(): void
    {
        $property = new ReflectionProperty(ReportDeliveryIssueCommand::class, 'returnMethod');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(EnumValueMatchConditionCompiler::EXCEPTION_TYPE_GUARANTEE_MESSAGE);

        $compilationException = self::catchException(
            fn() => $this->compile($property),
            PropertyExceptionMappingPrintCompilationFailedException::class,
        );

        self::assertPropertyCompilationFailedOn($property, $compilationException);

        throw $compilationException->getRootException();
    }

    public function testThrowsWhenFromClauseIsMissing(): void
    {
        $property = new ReflectionProperty(ReportDeliveryIssueCommand::class, 'deliveryPriority');

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('EnumValueMatchCondition requires `from:` to contain a class-string of a BackedEnum, got: NULL');

        $compilationException = self::catchException(
            fn() => $this->compile($property),
            PropertyExceptionMappingPrintCompilationFailedException::class,
        );

        self::assertPropertyCompilationFailedOn($property, $compilationException);

        throw $compilationException->getRootException();
    }

    public function testThrowsWhenFromClassIsNotBackedEnum(): void
    {
        $property = new ReflectionProperty(ReportDeliveryIssueCommand::class, 'issue');

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(sprintf(
            'EnumValueMatchCondition requires `from:` to contain a class-string of a BackedEnum, got: %s',
            var_export(DeliveryIssue::class, return: true),
        ));

        $compilationException = self::catchException(
            fn() => $this->compile($property),
            PropertyExceptionMappingPrintCompilationFailedException::class,
        );

        self::assertPropertyCompilationFailedOn($property, $compilationException);

        throw $compilationException->getRootException();
    }

    public function testThrowsWhenFromMethodIsNotEnumFrom(): void
    {
        $property = new ReflectionProperty(ReportDeliveryIssueCommand::class, 'deliveryMethod');

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage("EnumValueMatchCondition must specify `from: [DeliveryMethod::class, 'from']`, got: `from: [DeliveryMethod::class, 'tryFrom']`.");

        $compilationException = self::catchException(
            fn() => $this->compile($property),
            PropertyExceptionMappingPrintCompilationFailedException::class,
        );

        self::assertPropertyCompilationFailedOn($property, $compilationException);

        throw $compilationException->getRootException();
    }

    public function testThrowsWhenPropertyTypeDoesNotIncludeIntOrString(): void
    {
        $property = new ReflectionProperty(ReportDeliveryIssueCommand::class, 'reshipmentMethod');

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(sprintf(EnumValueMatchConditionCompiler::PROPERTY_TYPE_GUARANTEE_MESSAGE, DeliveryMethod::class));

        $compilationException = self::catchException(
            fn() => $this->compile($property),
            PropertyExceptionMappingPrintCompilationFailedException::class,
        );

        self::assertPropertyCompilationFailedOn($property, $compilationException);

        throw $compilationException->getRootException();
    }

    public function testCompilesWhenPropertyTypeIncludesIntOrString(): void
    {
        $property = new ReflectionProperty(ReportDeliveryIssueCommand::class, 'reshipmentPriority');

        $this->compile($property);
    }

    private function compile(ReflectionProperty $property): void
    {
        $blueprint = $this->compiler->compile($property);

        self::assertNotNull($blueprint);
    }
}
