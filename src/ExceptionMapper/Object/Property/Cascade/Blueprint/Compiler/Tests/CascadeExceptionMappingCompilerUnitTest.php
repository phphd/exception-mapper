<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\Compiler\Tests;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\PublicServiceCompilerPass;
use PhPhD\ExceptionMapper\Object\Property;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\CascadePropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\Compiler\Tests\Stub\Category\Subcategory;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\Compiler\Tests\Stub\Order\PlaceOrderCommand;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\Compiler\Tests\Stub\Order\Shipping\ShippingAddress;
use PhPhD\ExceptionMapper\Tests\Probe\ProbeSet;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

/** @internal */
#[CoversClass(Property\Cascade\Blueprint\Compiler\CascadePropertyExceptionMappingCompiler::class)]
#[CoversClass(Property\Cascade\Blueprint\Compiler\Type\PossiblyExceptionMappedType::class)]
#[CoversClass(Property\Type\PropertyType::class)]
#[CoversClass(Property\Type\Specification\AnyType::class)]
#[CoversClass(Property\Type\Specification\MixedType::class)]
#[CoversClass(Property\Type\Specification\MixedObjectType::class)]
#[CoversClass(Property\Type\Specification\MixedIterableType::class)]
final class CascadeExceptionMappingCompilerUnitTest extends TestCase
{
    private const PROBED_CLASSES = [
        PlaceOrderCommand::class,
        ShippingAddress::class,
        Subcategory::class,
    ];

    /** @var ExceptionMappingCompiler<ReflectionProperty,CascadePropertyExceptionMatcherBlueprint> */
    private ExceptionMappingCompiler $compiler;

    protected function setUp(): void
    {
        parent::setUp();

        $container = (new PhdExceptionMapperExtension())->getContainer([
            'kernel.environment' => 'test',
            'kernel.build_dir' => __DIR__.'/var',
        ]);

        $container->addCompilerPass(new PublicServiceCompilerPass(ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.CascadePropertyExceptionMatcherBlueprint::class.'>'));

        $container->compile();

        /** @var ExceptionMappingCompiler<ReflectionProperty,CascadePropertyExceptionMatcherBlueprint> $compiler */
        $compiler = $container->get(ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.CascadePropertyExceptionMatcherBlueprint::class.'>');
        $this->compiler = $compiler;
    }

    #[DataProvider('looselyTypedPropertyDataProvider')]
    #[DataProvider('iterableTypedPropertyDataProvider')]
    #[DataProvider('relativeClassTypedPropertyDataProvider')]
    #[DataProvider('interfaceTypedPropertyDataProvider')]
    #[DataProvider('nonFinalClassTypedPropertyDataProvider')]
    #[DataProvider('finalExceptionMappedClassTypedPropertyDataProvider')]
    public function testPossiblyExceptionMappedPropertyIsIncluded(ReflectionProperty $property): void
    {
        $this->assertIsIncluded($property);
    }

    /** @return iterable<string,array{ReflectionProperty}> */
    public static function looselyTypedPropertyDataProvider(): iterable
    {
        return self::probes()->of(CascadeInclusionRule::LooselyTypedPropertyIsIncluded);
    }

    /** @return iterable<string,array{ReflectionProperty}> */
    public static function iterableTypedPropertyDataProvider(): iterable
    {
        return self::probes()->of(CascadeInclusionRule::IterableTypedPropertyIsIncluded);
    }

    /** @return iterable<string,array{ReflectionProperty}> */
    public static function relativeClassTypedPropertyDataProvider(): iterable
    {
        return self::probes()->of(CascadeInclusionRule::RelativeClassTypedPropertyIsIncluded);
    }

    /** @return iterable<string,array{ReflectionProperty}> */
    public static function interfaceTypedPropertyDataProvider(): iterable
    {
        return self::probes()->of(CascadeInclusionRule::InterfaceTypedPropertyIsIncluded);
    }

    /** @return iterable<string,array{ReflectionProperty}> */
    public static function nonFinalClassTypedPropertyDataProvider(): iterable
    {
        return self::probes()->of(CascadeInclusionRule::NonFinalClassTypedPropertyIsIncluded);
    }

    /** @return iterable<string,array{ReflectionProperty}> */
    public static function finalExceptionMappedClassTypedPropertyDataProvider(): iterable
    {
        return self::probes()->of(CascadeInclusionRule::FinalExceptionMappedClassTypedPropertyIsIncluded);
    }

    #[DataProvider('scalarTypedPropertyDataProvider')]
    #[DataProvider('enumTypedPropertyDataProvider')]
    #[DataProvider('builtInClassTypedPropertyDataProvider')]
    #[DataProvider('finalNonExceptionMappedClassTypedPropertyDataProvider')]
    public function testNeverExceptionMappedPropertyIsSkipped(ReflectionProperty $property): void
    {
        self::assertNull(
            $this->compiler->compile($property),
            ProbeSet::referenceOf($property).' must be skipped from the blueprint.',
        );
    }

    /** @return iterable<string,array{ReflectionProperty}> */
    public static function scalarTypedPropertyDataProvider(): iterable
    {
        return self::probes()->of(CascadeInclusionRule::ScalarTypedPropertyIsSkipped);
    }

    /** @return iterable<string,array{ReflectionProperty}> */
    public static function enumTypedPropertyDataProvider(): iterable
    {
        return self::probes()->of(CascadeInclusionRule::EnumTypedPropertyIsSkipped);
    }

    /** @return iterable<string,array{ReflectionProperty}> */
    public static function builtInClassTypedPropertyDataProvider(): iterable
    {
        return self::probes()->of(CascadeInclusionRule::BuiltInClassTypedPropertyIsSkipped);
    }

    /** @return iterable<string,array{ReflectionProperty}> */
    public static function finalNonExceptionMappedClassTypedPropertyDataProvider(): iterable
    {
        return self::probes()->of(CascadeInclusionRule::FinalNonExceptionMappedClassTypedPropertyIsSkipped);
    }

    private function assertIsIncluded(ReflectionProperty $property): void
    {
        $blueprint = $this->compiler->compile($property);

        self::assertInstanceOf(
            CascadePropertyExceptionMatcherBlueprint::class,
            $blueprint,
            ProbeSet::referenceOf($property).' must be included in the blueprint.',
        );
        self::assertSame(
            $property,
            $blueprint->property,
            ProbeSet::referenceOf($property).' blueprint must reference the very probed property.',
        );
    }

    private static function probes(): ProbeSet
    {
        return new ProbeSet(self::PROBED_CLASSES);
    }
}
