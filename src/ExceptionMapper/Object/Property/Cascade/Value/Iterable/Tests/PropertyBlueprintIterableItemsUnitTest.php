<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Iterable\Tests;

use ArrayObject;
use PhPhD\ExceptionMapper;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Matcher;
use PhPhD\ExceptionMapper\Object as _Object;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Iterable\Tests\Stub\RootObject;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatchList;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\Exception\NestedItemMatchedException;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\MessageWithNoTryAttribute;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\NestedItem;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/** @internal */
#[CoversClass(_Object\Property\Blueprint\PropertyExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\Property\Cascade\Blueprint\CascadePropertyExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\Property\Cascade\Value\Blueprint\CascadeExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\Property\Cascade\Value\Iterable\Blueprint\CascadeIterableExceptionMatcherBlueprint::class)]
#[CoversClass(Matcher\Composite\CompositeExceptionMatcher::class)]
#[CoversClass(_Object\Property\Cascade\Value\Iterable\Blueprint\ItemOfIterableExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\Property\Cascade\Value\Object\Blueprint\CascadeObjectExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\Property\Cascade\Value\Iterable\ItemOfIterableExceptionMatcherNode::class)]
#[CoversClass(_Object\Property\Type\Specification\MixedIterableType::class)]
final class PropertyBlueprintIterableItemsUnitTest extends TestCase
{
    /** @var ExceptionMapper<ExceptionMatchList> */
    private ExceptionMapper $mapper;

    protected function setUp(): void
    {
        parent::setUp();

        $container = (new PhdExceptionMapperExtension())->getContainer([
            'kernel.environment' => 'test',
            'kernel.build_dir' => __DIR__.'/var',
        ]);

        $container->compile();

        /** @var ExceptionMapper<ExceptionMatchList> $mapper */
        $mapper = $container->get(ExceptionMapper::class.'<'.ExceptionMatchList::class.'>');
        $this->mapper = $mapper;
    }

    public function testExceptionCanBeCaughtOnNestedArrayItems(): void
    {
        $message = RootObject::create()->withNestedArrayItems([
            new NestedItem(41),
            new NestedItem(57),
            new NestedItem(32),
        ]);
        $originalException = new NestedItemMatchedException(code: 57);

        $exceptionMatches = $this->mapper->map($originalException, $message);

        self::assertNotNull($exceptionMatches);
        self::assertCount(1, $exceptionMatches);

        [$exceptionMatch] = $exceptionMatches->toArray();

        self::assertSame('nestedArrayItems[1].property', $exceptionMatch->getNode()->getPropertyPath()->join('.'));
    }

    public function testExceptionCanBeCaughtOnANestedIterableItems(): void
    {
        $message = RootObject::create()->withNestedIterableItems(new ArrayObject([
            'first' => new NestedItem(1),
            'second' => new NestedItem(2),
            'third' => new NestedItem(3),
            4 => new NestedItem(2),
        ]));
        $originalException = new NestedItemMatchedException(code: 3);

        $exceptionMatches = $this->mapper->map($originalException, $message);

        self::assertNotNull($exceptionMatches);
        self::assertCount(1, $exceptionMatches);

        [$exceptionMatch] = $exceptionMatches->toArray();
        self::assertSame('nestedIterableItems[third].property', $exceptionMatch->getNode()->getPropertyPath()->join('.'));
    }

    public function testExceptionCanBeCaughtOnMixedArrayItems(): void
    {
        $message = RootObject::create()->withNestedArrayItems([
            'not an object',
            new MessageWithNoTryAttribute(1),
            new NestedItem(2),
            new MessageWithNoTryAttribute(3),
        ]);
        $originalException = new NestedItemMatchedException(code: 2);

        $exceptionMatches = $this->mapper->map($originalException, $message);

        self::assertNotNull($exceptionMatches);
        self::assertCount(1, $exceptionMatches);

        [$exceptionMatch] = $exceptionMatches->toArray();
        self::assertSame('nestedArrayItems[2].property', $exceptionMatch->getNode()->getPropertyPath()->join('.'));
    }
}
