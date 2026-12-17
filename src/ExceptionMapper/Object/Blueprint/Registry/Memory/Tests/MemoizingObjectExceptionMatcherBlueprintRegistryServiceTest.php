<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Memory\Tests;

use PhPhD\ExceptionMapper\Connector\Symfony\Tests\BundleTestCase;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\PublicServiceCompilerPass;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\Memory\MemoizingObjectExceptionMatcherBlueprintRegistry;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\ObjectExceptionMatcherBlueprintRegistry;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\HandleableMessageStub;
use PHPUnit\Framework\Attributes\CoversMethod;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Contracts\Service\ResetInterface;

/**
 * @internal
 *
 * @covers \PhPhD\ExceptionMapper\Object\Blueprint\Registry\Memory\MemoizingObjectExceptionMatcherBlueprintRegistry::clear
 */
#[CoversMethod(MemoizingObjectExceptionMatcherBlueprintRegistry::class, 'clear')]
final class MemoizingObjectExceptionMatcherBlueprintRegistryServiceTest extends BundleTestCase
{
    /** @var ObjectExceptionMatcherBlueprintRegistry<object> */
    private ObjectExceptionMatcherBlueprintRegistry $printRegistry;

    private ResetInterface $servicesResetter;

    protected function setUp(): void
    {
        parent::setUp();

        $container = self::getContainer();

        /** @var ObjectExceptionMatcherBlueprintRegistry<object> $printRegistry */
        $printRegistry = $container->get(ObjectExceptionMatcherBlueprintRegistry::class);
        $this->printRegistry = $printRegistry;

        /** @var ResetInterface $servicesResetter */
        $servicesResetter = $container->get('services_resetter');
        $this->servicesResetter = $servicesResetter;
    }

    /** @return array<int,CompilerPassInterface> */
    protected static function compilerPasses(): array
    {
        return [new PublicServiceCompilerPass(ObjectExceptionMatcherBlueprintRegistry::class)];
    }

    public function testMemoizedBlueprintsAreDroppedOnServicesReset(): void
    {
        $memoizedPrint = $this->printRegistry->getMatcherBlueprint(HandleableMessageStub::class);

        $this->servicesResetter->reset();

        $freshPrint = $this->printRegistry->getMatcherBlueprint(HandleableMessageStub::class);

        self::assertNotSame($memoizedPrint, $freshPrint);
    }
}
