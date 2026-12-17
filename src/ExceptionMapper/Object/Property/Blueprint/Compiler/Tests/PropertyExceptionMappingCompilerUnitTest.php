<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Tests;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\PublicServiceCompilerPass;
use PhPhD\ExceptionMapper\Object as _Object;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Tests\Stub\PullRequest\Branch;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Tests\Stub\PullRequest\OpenPullRequestCommand;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Tests\Probe\ProbeSet;
use PhPhD\ExceptionMapper\Util;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

/** @internal */
#[CoversClass(_Object\Property\Blueprint\Compiler\PropertyExceptionMappingCompiler::class)]
#[CoversClass(_Object\Property\Catch_\Blueprint\Compiler\CatchExceptionMappingCompiler::class)]
#[CoversClass(Util\Iterator\IsEmptyIterable::class)]
final class PropertyExceptionMappingCompilerUnitTest extends TestCase
{
    private const PROBED_CLASSES = [
        OpenPullRequestCommand::class,
        Branch::class,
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

        $container->addCompilerPass(new PublicServiceCompilerPass(ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>'));

        $container->compile();

        /** @var ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint> $compiler */
        $compiler = $container->get(ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>');
        $this->compiler = $compiler;
    }

    #[DataProvider('catchAttributedPropertyDataProvider')]
    public function testCatchAttributedPropertyIsIncludedRegardlessOfType(ReflectionProperty $property): void
    {
        $this->assertIsIncluded($property);
    }

    /** @return iterable<string,array{ReflectionProperty}> */
    public static function catchAttributedPropertyDataProvider(): iterable
    {
        return self::probes()->of(PropertyInclusionRule::CatchAttributedPropertyIsIncluded);
    }

    #[DataProvider('nonCatchAttributedPropertyDataProvider')]
    public function testNonCatchAttributedPropertyIsSkipped(ReflectionProperty $property): void
    {
        $this->assertIsSkipped($property);
    }

    /** @return iterable<string,array{ReflectionProperty}> */
    public static function nonCatchAttributedPropertyDataProvider(): iterable
    {
        return self::probes()->of(PropertyInclusionRule::NonCatchAttributedPropertyIsSkipped);
    }

    private function assertIsIncluded(ReflectionProperty $property): void
    {
        $blueprint = $this->compiler->compile($property);

        self::assertInstanceOf(
            PropertyExceptionMatcherBlueprint::class,
            $blueprint,
            ProbeSet::referenceOf($property).' must be included in the blueprint.',
        );
        self::assertSame(
            $property,
            $blueprint->property,
            ProbeSet::referenceOf($property).' blueprint must reference the very probed property.',
        );
    }

    private function assertIsSkipped(ReflectionProperty $property): void
    {
        self::assertNull(
            $this->compiler->compile($property),
            ProbeSet::referenceOf($property).' must be skipped from the blueprint.',
        );
    }

    private static function probes(): ProbeSet
    {
        return new ProbeSet(self::PROBED_CLASSES);
    }
}
