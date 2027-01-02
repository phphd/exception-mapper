<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Tests\Unit;

use ArrayObject;
use PhPhD\ExceptionMapper;
use PhPhD\ExceptionMapper\Blueprint;
use PhPhD\ExceptionMapper\Connector;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Object as _Object;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation\Tests\Stub\ObjectPropertyMatchedException;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\Exception\AnException;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\Exception\CompositeException;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\Exception\CompositeExceptionUnwrapper;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\Exception\NestedItemMatchedException;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\Exception\NestedPropertyMatchedException;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\Exception\StaticPropertyMatchedException;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\HandleableMessageStub;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\MessageWithNoTryAttribute;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\NestedHandleableMessage;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\NestedItem;
use PhPhD\ExceptionMapper\Util;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/** @internal */
#[CoversClass(Connector\Symfony\PhdExceptionMapperExtension::class)]
#[CoversFunction('PhPhD\ExceptionMapper\Connector\Symfony\aliasTo')]
#[CoversClass(Util\Iterator\MemoizingIteratorAggregate::class)]
#[CoversClass(Blueprint\Matcher\DeferredExceptionMatcherIterator::class)]
#[CoversClass(_Object\Try_::class)]
#[CoversClass(_Object\ObjectExceptionMatcherNode::class)]
#[CoversClass(_Object\Blueprint\ObjectExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\Blueprint\Registry\Compiler\ObjectExceptionMappingCompiler::class)]
#[CoversClass(_Object\Blueprint\Registry\Compiler\CompilingObjectExceptionMatcherBlueprintRegistry::class)]
#[CoversClass(_Object\Property\PropertyExceptionMatcherNode::class)]
#[CoversClass(_Object\Property\Path\PropertyPath::class)]
#[CoversMethod(_Object\Property\Type\PropertyType::class, 'compoundTypeTakes')]
#[CoversClass(_Object\Property\Type\Specification\MixedObjectType::class)]
#[CoversClass(_Object\Property\Blueprint\PropertyExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\Property\Catch_::class)]
#[CoversClass(_Object\Property\Catch_\CatchExceptionMatcherNode::class)]
#[CoversClass(_Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\Property\Catch_\Match\ExceptionReciprocal::class)]
#[CoversClass(_Object\Property\Catch_\Match\ExceptionMatch::class)]
#[CoversClass(_Object\Property\Catch_\Match\ExceptionMatchList::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\Blueprint\PreCompiledMatchConditionBlueprint::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\Composite\CompositeMatchCondition::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\Composite\CompositeMatchConditionBlueprint::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\Composite\CompositeMatchConditionCompiler::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\Class\ExceptionClassMatchCondition::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\Class\ExceptionClassMatchConditionCompiler::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\Qualified\QualifiedMatchConditionCompiler::class)]
#[CoversClass(_Object\Property\Catch_\Match\Formatter\Format\Adapter\ExceptionMatchTargetFormatterAdapter::class)]
#[CoversClass(_Object\Property\Catch_\Match\Formatter\Defaulting\DefaultingExceptionMatchFormatter::class)]
#[CoversClass(_Object\Property\Catch_\Match\Formatter\PortedExceptionMatchFormatter::class)]
#[CoversClass(_Object\Property\Catch_\Match\Port\ExceptionToMatchListMapper::class)]
#[CoversClass(_Object\Property\Catch_\Match\Port\Symfony\Validator\ExceptionToViolationListMapper::class)]
#[CoversClass(_Object\Property\Cascade\Blueprint\CascadePropertyExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\Property\Cascade\Value\Blueprint\CascadeExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\Property\Cascade\Value\Object\Blueprint\CascadeObjectExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\Property\Cascade\Value\Iterable\ItemOfIterableExceptionMatcherNode::class)]
final class ExceptionMapperUnitTest extends TestCase
{
    /** @var ExceptionMapper<ConstraintViolationListInterface> */
    private ExceptionMapper $exceptionMapper;

    protected function setUp(): void
    {
        parent::setUp();

        $container = (new PhdExceptionMapperExtension(nativeProxiesAllowed: false))->getContainer([
            'kernel.environment' => 'test',
            'kernel.build_dir' => __DIR__.'/var',
            'phd_exception_mapper.translation_domain' => 'domain',
        ]);

        $translator = $this->createMock(TranslatorInterface::class);
        $translations = [
            'domain' => [
                'nested.message' => 'nested.message - translated',
            ],
        ];
        $translator->method('trans')
            ->willReturnCallback(static fn(string $id, array $params, string $domain): string => $translations[$domain][$id] ?? $id)
        ;
        $container->set('translator', $translator);

        $container
            ->register(CompositeExceptionUnwrapper::class, CompositeExceptionUnwrapper::class)
            ->setArguments([new Reference('.inner')])
            ->setDecoratedService('phd_exception_toolkit.exception_unwrapper.stack')
        ;

        $container->compile();

        /** @var ExceptionMapper<ConstraintViolationListInterface> $mapper */
        $mapper = $container->get(ExceptionMapper::class.'<'.ConstraintViolationListInterface::class.'>');
        $this->exceptionMapper = $mapper;
    }

    public function testExceptionIsNotCapturedForMessageWithoutExceptionalValidationAttribute(): void
    {
        $message = new MessageWithNoTryAttribute(123);
        $exception = new AnException();

        $violationList = $this->exceptionMapper->map($exception, $message);

        self::assertNull($violationList);
    }

    public function testCaptureExceptionMappedToProperty(): void
    {
        $message = HandleableMessageStub::create();
        $originalException = new AnException();

        $violationList = $this->exceptionMapper->map($originalException, $message);

        self::assertNotNull($violationList);
        self::assertCount(1, $violationList);

        /** @var ConstraintViolationInterface $violation */
        $violation = $violationList[0];
        self::assertSame('property', $violation->getPropertyPath());
    }

    public function testCaptureExceptionMappedToStaticProperty(): void
    {
        $message = HandleableMessageStub::create();
        $originalException = new StaticPropertyMatchedException();

        /** @var ConstraintViolationListInterface $violationList */
        $violationList = $this->exceptionMapper->map($originalException, $message);

        /** @var ConstraintViolationInterface $violation */
        [$violation] = $violationList;

        self::assertSame('staticProperty', $violation->getPropertyPath());
        self::assertSame('foo', $violation->getInvalidValue());
    }

    public function testNestedObjectIsNotCapturedWhenPropertyIsNotInitialized(): void
    {
        $message = HandleableMessageStub::create();
        $exception = new NestedPropertyMatchedException();

        $violationList = $this->exceptionMapper->map($exception, $message);

        self::assertNull($violationList);
    }

    public function testCaptureNestedObjectPropertyException(): void
    {
        $message = HandleableMessageStub::create()->withNestedObject(new NestedHandleableMessage());
        $originalException = new NestedPropertyMatchedException();

        $violationList = $this->exceptionMapper->map($originalException, $message);

        self::assertNotNull($violationList);
        self::assertCount(1, $violationList);

        /** @var ConstraintViolationInterface $violation */
        $violation = $violationList[0];

        self::assertSame('nested.message - translated', $violation->getMessage());
        self::assertSame('nested.message', $violation->getMessageTemplate());
        self::assertSame('nestedObject.nestedProperty', $violation->getPropertyPath());
        self::assertNull($violation->getInvalidValue());
    }

    public function testUncaughtExceptionsAreNotAllowed(): void
    {
        $message = HandleableMessageStub::create()
            ->withNestedArrayItems([
                'first' => new NestedItem(1),
                'second' => new NestedItem(2),
            ])
        ;

        $exceptionAdapter = new CompositeException([
            new NestedItemMatchedException(code: 1),
            new NestedItemMatchedException(code: 3), // not caught
        ]);

        $violationList = $this->exceptionMapper->map($exceptionAdapter, $message);

        self::assertNull($violationList);
    }

    public function testCaptureMultipleExceptions(): void
    {
        $message = HandleableMessageStub::create()
            ->withNestedArrayItems([
                'first' => new NestedItem(2),
            ])
            ->withNestedIterableItems(new ArrayObject([
                'second' => new NestedItem(1),
            ]))
        ;

        $exceptionAdapter = new CompositeException([
            new NestedItemMatchedException(code: 1),
            new AnException(),
            new ObjectPropertyMatchedException(),
            new NestedItemMatchedException(code: 2),
        ]);

        $violationList = $this->exceptionMapper->map($exceptionAdapter, $message);

        self::assertNotNull($violationList);
        self::assertCount(4, $violationList);

        /** @var ConstraintViolationInterface $firstViolation */
        $firstViolation = $violationList[0];
        self::assertSame('property', $firstViolation->getPropertyPath());

        /** @var ConstraintViolationInterface $secondViolation */
        $secondViolation = $violationList[1];
        self::assertSame('objectProperty', $secondViolation->getPropertyPath());

        /** @var ConstraintViolationInterface $thirdViolation */
        $thirdViolation = $violationList[2];
        self::assertSame('nestedArrayItems[first].property', $thirdViolation->getPropertyPath());

        /** @var ConstraintViolationInterface $fourthViolation */
        $fourthViolation = $violationList[3];
        self::assertSame('nestedIterableItems[second].property', $fourthViolation->getPropertyPath());
    }
}
