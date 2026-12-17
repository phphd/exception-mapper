<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Memory\Tests;

use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\PublicServiceCompilerPass;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\Memory\MemoizingObjectExceptionMatcherBlueprintRegistry;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\ObjectExceptionMatcherBlueprintRegistry;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\HandleableMessageStub;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/** @internal */
#[CoversClass(MemoizingObjectExceptionMatcherBlueprintRegistry::class)]
final class MemoizingObjectExceptionMatcherBlueprintRegistryUnitTest extends TestCase
{
    /** @var ObjectExceptionMatcherBlueprintRegistry<object> */
    private ObjectExceptionMatcherBlueprintRegistry $printRegistry;

    protected function setUp(): void
    {
        parent::setUp();

        $container = (new PhdExceptionMapperExtension())->getContainer([
            'kernel.environment' => 'test',
            'kernel.build_dir' => __DIR__.'/var',
        ]);

        $container->addCompilerPass(new PublicServiceCompilerPass(ObjectExceptionMatcherBlueprintRegistry::class));

        $container->compile();

        /** @var ObjectExceptionMatcherBlueprintRegistry<object> $printRegistry */
        $printRegistry = $container->get(ObjectExceptionMatcherBlueprintRegistry::class);
        $this->printRegistry = $printRegistry;
    }

    public function testBlueprintsAreMemoized(): void
    {
        self::assertSame(
            $this->printRegistry->getMatcherBlueprint(HandleableMessageStub::class),
            $this->printRegistry->getMatcherBlueprint(HandleableMessageStub::class),
        );
        self::assertInstanceOf(
            ObjectExceptionMatcherBlueprint::class,
            $this->printRegistry->getMatcherBlueprint(HandleableMessageStub::class),
        );
    }
}
