<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\Tests;

use InvalidArgumentException;
use LogicException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecoratorInjector;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompilerSetupMiddleware;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\PublicServiceCompilerPass;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Exception\PropertyExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Exception\Tests\Trait\AssertPropertyCompilationFailedOn;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\EnumValueMatchConditionCompiler;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\Tests\Stub\Issue\DeliveryIssue;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\Tests\Stub\Method\DeliveryMethod;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\Tests\Stub\ReportDeliveryIssueCommand;
use PhPhD\ExceptionMapper\Tests\Trait\CatchException;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

use function sprintf;
use function var_export;

/**
 * @covers \PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\EnumValueMatchConditionCompiler
 * @covers \PhPhD\ExceptionMapper\Object\Property\Type\PropertyType
 * @covers \PhPhD\ExceptionMapper\Object\Property\Type\Specification\IntType
 * @covers \PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\PropertyExceptionMappingCompiler
 * @covers \PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Exception\PropertyExceptionMappingPrintCompilationFailedException
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionMappingPrintCompilationFailedException::getRootException
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompilerSetupMiddleware
 * @covers \PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Eager\PropertyEagerExceptionMappingCompiler
 * @covers \PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Eager\CatchEagerExceptionMappingCompiler
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\Delegating\DelegatingExceptionMappingCompilerDecoratorInjector
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\Decorating\DecoratingExceptionMappingCompilerDecoratorInjector
 *
 * @internal
 */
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

        $container->addCompilerPass(new PublicServiceCompilerPass(ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>'));
        $container->addCompilerPass(new PublicServiceCompilerPass(FaultTolerantExceptionMappingCompilerSetupMiddleware::class));
        $container->addCompilerPass(new PublicServiceCompilerPass(ExceptionMappingCompilerDecoratorInjector::class.'<'.EagerExceptionMappingCompiler::class.'>'));

        $container->compile();

        /** @var ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint> $compiler */
        $compiler = $container->get(ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>');

        /** @var ExceptionMappingCompilerDecoratorInjector $eagerMiddleware */
        $eagerMiddleware = $container->get(ExceptionMappingCompilerDecoratorInjector::class.'<'.EagerExceptionMappingCompiler::class.'>');

        /** @var FaultTolerantExceptionMappingCompilerSetupMiddleware $faultTolerantMiddleware */
        $faultTolerantMiddleware = $container->get(FaultTolerantExceptionMappingCompilerSetupMiddleware::class);
//        dd($eagerMiddleware);

        dd($eagerMiddleware->injectTo($compiler));
//        dd($faultTolerantMiddleware->wrap($compiler));
        dd($eagerMiddleware->injectTo($faultTolerantMiddleware->wrap($compiler)));
        $this->compiler = $compiler->injecting($faultTolerantMiddleware)->injecting($eagerMiddleware);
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
