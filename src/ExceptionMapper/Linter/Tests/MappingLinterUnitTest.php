<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Tests;

use PhPhD\ExceptionMapper\Blueprint;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\PublicServiceCompilerPass;
use PhPhD\ExceptionMapper\Linter;
use PhPhD\ExceptionMapper\Linter\MappingLinter;
use PhPhD\ExceptionMapper\Linter\Report\Defect\Severity\DefectSeverity;
use PhPhD\ExceptionMapper\Linter\Report\LintReport;
use PhPhD\ExceptionMapper\Linter\Tests\Stub\AbstractTryMessage;
use PhPhD\ExceptionMapper\Linter\Tests\Stub\EnumAbsentFromConditionMessage;
use PhPhD\ExceptionMapper\Linter\Tests\Stub\Formatter\UnregisteredFormatter;
use PhPhD\ExceptionMapper\Linter\Tests\Stub\Formatter\UnregisteredFormatterMessage;
use PhPhD\ExceptionMapper\Linter\Tests\Stub\IncompatibleFormatterMessage;
use PhPhD\ExceptionMapper\Linter\Tests\Stub\LazilyDiscoveredUnknownMatchConditionMessage;
use PhPhD\ExceptionMapper\Linter\Tests\Stub\StrayCatch\ChildOfStrayParentCatchMessage;
use PhPhD\ExceptionMapper\Linter\Tests\Stub\StrayCatch\PrivateParentCatchMessage;
use PhPhD\ExceptionMapper\Linter\Tests\Stub\TryAbsentCatchBrokenMessage;
use PhPhD\ExceptionMapper\Linter\Tests\Stub\TryPresentCatchAbsentMessage;
use PhPhD\ExceptionMapper\Linter\Tests\Stub\UndefinedConstantConditionMessage;
use PhPhD\ExceptionMapper\Object as _Object;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Iterable\Tests\Stub\RootObject;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Exception\CatchAttributeInstantiationFailedException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Exception\CatchExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded\ViolationsEmbeddedException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded\ViolationsEmbeddedExceptionFormatter;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\HandleableMessageStub;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\MessageWithNoTryAttribute;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\NestedHandleableMessage;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\NestedItem;
use PhPhD\ExceptionMapper\Util;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Exception\ValidationFailedException;

/** @internal */
#[CoversClass(Util\Iterator\MemoizingIteratorAggregate::class)]
#[CoversClass(Util\Log\SpyLogger::class)]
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
#[CoversClass(Blueprint\Compiler\ExceptionWrapping\ExceptionWrappingExceptionMappingCompiler::class)]
#[CoversClass(Blueprint\Compiler\Eager\EagerExceptionMappingCompiler::class)]
#[CoversClass(_Object\Blueprint\ObjectExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\Blueprint\Registry\Compiler\ObjectExceptionMappingCompiler::class)]
#[CoversClass(_Object\Blueprint\Registry\Compiler\Exception\ObjectExceptionMappingPrintCompilationFailedException::class)]
#[CoversClass(_Object\Blueprint\Registry\Compiler\Eager\EagerObjectExceptionMappingCompilerDeriver::class)]
#[CoversClass(_Object\Property\Blueprint\PropertyExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\Property\Blueprint\Compiler\PropertyExceptionMappingCompiler::class)]
#[CoversClass(_Object\Property\Blueprint\Compiler\Exception\PropertyExceptionMappingPrintCompilationFailedException::class)]
#[CoversClass(_Object\Property\Blueprint\Compiler\Eager\EagerPropertyExceptionMappingCompilerDeriver::class)]
#[CoversClass(_Object\Property\Cascade\Blueprint\CascadePropertyExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\Property\Cascade\Blueprint\Compiler\CascadePropertyExceptionMappingCompiler::class)]
#[CoversClass(_Object\Property\Type\PropertyType::class)]
#[CoversClass(_Object\Property\Type\Specification\SelfType::class)]
#[CoversClass(_Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\Property\Catch_\Blueprint\Compiler\CatchExceptionMappingCompiler::class)]
#[CoversClass(_Object\Property\Catch_\Blueprint\Compiler\Exception\CatchAttributeInstantiationFailedException::class)]
#[CoversClass(_Object\Property\Catch_\Blueprint\Compiler\Exception\CatchExceptionMappingPrintCompilationFailedException::class)]
#[CoversClass(_Object\Property\Catch_\Blueprint\Compiler\Eager\EagerCatchExceptionMappingCompilerDeriver::class)]
#[CoversClass(_Object\Property\Catch_\Match\Formatter\Compiler\ExceptionMatchFormatterCompiler::class)]
#[CoversClass(_Object\Property\Catch_\Match\Formatter\Qualified\ExceptionMatchQualifiedFormatter::class)]
#[CoversClass(_Object\Property\Catch_\Match\Formatter\Qualified\UnregisteredExceptionMatchFormatterException::class)]
#[CoversClass(_Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterDoesNotTakeExceptionTypeException::class)]
#[CoversClass(_Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterClassGenericName::class)]
#[CoversClass(_Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterClassGenericNameUnion::class)]
#[CoversClass(_Object\Property\Catch_\Match\Formatter\Qualified\Registry\GenericParameterDoesNotTakeTypeException::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\Composite\CompositeMatchConditionBlueprint::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\Composite\CompositeMatchConditionCompiler::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\Qualified\QualifiedMatchConditionCompiler::class)]
#[CoversClass(Linter\Class\ClassMappingLinter::class)]
#[CoversClass(Linter\Report\LintReport::class)]
#[CoversClass(Linter\Report\Class\ClassReport::class)]
#[CoversClass(Linter\Report\Defect\MappingDefect::class)]
#[CoversClass(Linter\Report\Defect\Location\DefectLocation::class)]
#[CoversClass(Linter\Class\DefectCollector\CompilationDefectCollector::class)]
#[CoversClass(Linter\Class\DefectCollector\CompilationDefectCollectingCompilerDeriver::class)]
final class MappingLinterUnitTest extends TestCase
{
    /** @var MappingLinter<class-string, LintReport> */
    private MappingLinter $linter;

    protected function setUp(): void
    {
        parent::setUp();

        $container = (new PhdExceptionMapperExtension())->getContainer([
            'kernel.environment' => 'test',
            'kernel.build_dir' => __DIR__.'/var',
        ]);

        $container->addCompilerPass(new PublicServiceCompilerPass(MappingLinter::class.'<class-string,'.LintReport::class.'>'));

        $container->compile();

        /** @var MappingLinter<class-string,LintReport> $linter */
        $linter = $container->get(MappingLinter::class.'<class-string,'.LintReport::class.'>');

        $this->linter = $linter;
    }

    public function testTryAttributedClassMissingCatchAttributedAndCascadingPropertiesIsReported(): void
    {
        [$classReport] = $this->linter->lint([TryPresentCatchAbsentMessage::class])->getClassReports();

        [$defect] = $classReport->getDefects();

        self::assertSame(DefectSeverity::Error, $defect->getSeverity());
        self::assertSame(TryPresentCatchAbsentMessage::class, $defect->getLocation()->toReference());
        self::assertSame([
            '#[Try_] class does not define any #[Catch_] mappings and no cascade matchable properties, so it never matches.',
            'Class exception mapping compilation has failed.',
        ], $defect->getMessages());
    }

    public function testCatchAttributesPresentButTryAttributeMissingIsReported(): void
    {
        [$classReport] = $this->linter->lint([MessageWithNoTryAttribute::class])->getClassReports();

        [$defect] = $classReport->getDefects();
        self::assertCount(1, $classReport->getDefects());

        self::assertSame(DefectSeverity::Warning, $defect->getSeverity());
        self::assertSame(MessageWithNoTryAttribute::class.'::$property', $defect->getLocation()->toReference());
        self::assertSame([
            'Properties declare #[Catch_] mappings, but the class is not marked with #[Try_] attribute, so it never matches.',
        ], $defect->getMessages());
    }

    public function testBrokenCatchAttributedPropertiesOfMissingTryAttributeClassAreReported(): void
    {
        [$classReport] = $this->linter->lint([TryAbsentCatchBrokenMessage::class])->getClassReports();

        [$defect] = $classReport->getDefects();
        self::assertCount(1, $classReport->getDefects());

        self::assertSame(DefectSeverity::Error, $defect->getSeverity());
        self::assertSame(TryAbsentCatchBrokenMessage::class.'::$divisor', $defect->getLocation()->toReference());
        self::assertSame([
            'Specified origin class/function "isset" does not exist.',
            '#[Catch_] exception mapping compilation failed.',
        ], $defect->getMessages());
    }

    public function testAbstractTryAttributedClassIsReported(): void
    {
        [$classReport] = $this->linter->lint([AbstractTryMessage::class])->getClassReports();

        [$defect] = $classReport->getDefects();

        self::assertSame(DefectSeverity::Error, $defect->getSeverity());
        self::assertSame([
            '#[Try_] on an abstract class has no effect: the attribute is not inherited by the subclasses.',
            'Class exception mapping compilation has failed.',
        ], $defect->getMessages());
    }

    public function testStrayPrivateCatchAttributedPropertiesAreReported(): void
    {
        [$classReport] = $this->linter->lint([ChildOfStrayParentCatchMessage::class])->getClassReports();

        [$defect] = $classReport->getDefects();

        self::assertSame(DefectSeverity::Warning, $defect->getSeverity());
        self::assertSame(ChildOfStrayParentCatchMessage::class.'::$parentDivisor', $defect->getLocation()->toReference());
        self::assertSame([
            'Private property '.PrivateParentCatchMessage::class.'::$parentDivisor declares #[Catch_] mappings that are invisible to '.ChildOfStrayParentCatchMessage::class.'.',
        ], $defect->getMessages());
    }

    public function testUnregisteredFormatterIsReported(): void
    {
        [$classReport] = $this->linter->lint([UnregisteredFormatterMessage::class])->getClassReports();

        [$defect] = $classReport->getDefects();

        self::assertSame(DefectSeverity::Error, $defect->getSeverity());
        self::assertSame(UnregisteredFormatterMessage::class.'::$divisor', $defect->getLocation()->toReference());
        self::assertSame([
            'Exception Match Formatter is not registered: "'.UnregisteredFormatter::class.'"',
            '#[Catch_] exception mapping compilation failed.',
        ], $defect->getMessages());
    }

    public function testIncompatibleFormatterIsReported(): void
    {
        [$classReport] = $this->linter->lint([IncompatibleFormatterMessage::class])->getClassReports();

        [$defect] = $classReport->getDefects();

        self::assertSame(DefectSeverity::Error, $defect->getSeverity());
        self::assertSame(IncompatibleFormatterMessage::class.'::$divisor', $defect->getLocation()->toReference());
        self::assertSame([
            'Generic parameter does not take "DivisionByZeroError" type. Allowed types: '.ViolationsEmbeddedException::class.', '.ValidationFailedException::class.'.',
            'Exception Match Formatter "'.ViolationsEmbeddedExceptionFormatter::class.'" does not take the exception type.',
            '#[Catch_] exception mapping compilation failed.',
        ], $defect->getMessages());
    }

    public function testBrokenMatchConditionMappingIsReported(): void
    {
        [$classReport] = $this->linter->lint([EnumAbsentFromConditionMessage::class])->getClassReports();

        [$defect] = $classReport->getDefects();

        self::assertSame(DefectSeverity::Error, $defect->getSeverity());
        self::assertSame(EnumAbsentFromConditionMessage::class.'::$deliveryMethod', $defect->getLocation()->toReference());
        self::assertSame([
            'EnumValueMatchCondition requires `from:` to contain a class-string of a BackedEnum, got: NULL',
            '#[Catch_] exception mapping compilation failed.',
        ], $defect->getMessages());
    }

    public function testUndefinedMatchConstantIsReported(): void
    {
        [$classReport] = $this->linter->lint([UndefinedConstantConditionMessage::class])->getClassReports();

        [$defect] = $classReport->getDefects();

        self::assertSame(DefectSeverity::Error, $defect->getSeverity());
        self::assertSame(UndefinedConstantConditionMessage::class.'::$divisor', $defect->getLocation()->toReference());

        $cause = $defect->getCause();
        self::assertInstanceOf(CatchExceptionMappingPrintCompilationFailedException::class, $cause);
        self::assertInstanceOf(CatchAttributeInstantiationFailedException::class, $cause->getPrevious());

        self::assertSame([
            'Undefined constant "PhPhD\\ExceptionMapper\\Object\\Property\\Catch_\\Match\\Condition\\Undefined\\undefined_condition"',
            '#[Catch_] attribute instantiation failed.',
            '#[Catch_] exception mapping compilation failed.',
        ], $defect->getMessages());
    }

    public function testLazilyCompiledBrokenMatchConditionIsReported(): void
    {
        [$classReport] = $this->linter->lint([LazilyDiscoveredUnknownMatchConditionMessage::class])->getClassReports();

        [$defect] = $classReport->getDefects();

        self::assertSame(DefectSeverity::Error, $defect->getSeverity());
        self::assertSame(LazilyDiscoveredUnknownMatchConditionMessage::class.'::$divisor', $defect->getLocation()->toReference());
        self::assertInstanceOf(CatchExceptionMappingPrintCompilationFailedException::class, $defect->getCause());
        self::assertSame([
            'Match condition compiler not found for: unknown_condition',
            '#[Catch_] exception mapping compilation failed.',
        ], $defect->getMessages());
    }

    public function testNoDefectIsReportedOnAValidNestedOnlyMapping(): void
    {
        $defects = $this->linter->lint([RootObject::class])->getClassReports();

        self::assertSame([], $defects);
    }

    public function testNoDefectsAreReportedOnValidMappings(): void
    {
        $report = $this->linter->lint([
            HandleableMessageStub::class,
            NestedHandleableMessage::class,
            NestedItem::class,
        ]);

        self::assertFalse($report->hasDefects());
        self::assertSame([], $report->getClassReports());
    }
}
