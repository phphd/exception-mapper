<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\FaultTolerant\Tests;

use PhPhD\ExceptionMapper;
use PhPhD\ExceptionMapper\Connector;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\Trait\AssertLazyService;
use PhPhD\ExceptionMapper\FaultTolerant;
use PhPhD\ExceptionMapper\FaultTolerant\FaultTolerantExceptionMapper;
use PhPhD\ExceptionMapper\FaultTolerant\Tests\Stub\FailingExceptionMapper;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

use function is_string;

/** @internal */
#[CoversClass(Connector\Symfony\PhdExceptionMapperExtension::class)]
#[CoversClass(FaultTolerant\FaultTolerantExceptionMapperDecorationCompilerPass::class)]
final class FaultTolerantExceptionMapperDecorationCompilerPassUnitTest extends TestCase
{
    use AssertLazyService;

    private ContainerBuilder $container;

    protected function setUp(): void
    {
        parent::setUp();

        $extension = new PhdExceptionMapperExtension(generatedProxiesAllowed: true);

        $this->container = $extension->getContainer([
            'kernel.environment' => 'test',
            'kernel.build_dir' => __DIR__.'/var',
            'kernel.debug' => false,
        ]);

        $mapper = $this->container
            ->register(FailingExceptionMapper::class, FailingExceptionMapper::class)
            ->setAutoconfigured(autoconfigured: true)
            ->setPublic(boolean: true)
            ->setLazy(lazy: true)
        ;

        if (is_string($interface = $extension->hintLazy(ExceptionMapper::class))) {
            $mapper->addTag('proxy', ['interface' => $interface]);
        }
    }

    /** Standalone-using clients that don't specify debug mode should encounter mapper's exception */
    public function testMappersAreNotFaultTolerantWhenDebugModeIsUnset(): void
    {
        $this->container->getParameterBag()->remove('kernel.debug');
        $this->container->compile();

        self::assertNotInstanceOf(FaultTolerantExceptionMapper::class, $this->container->get(FailingExceptionMapper::class));
    }

    /** Debug mode permits exception shadowing so that them mapper exception's root cause can be solved */
    public function testMappersAreNotFaultTolerantWhenDebugModeIsTrue(): void
    {
        $this->container->setParameter('kernel.debug', value: true);
        $this->container->compile();

        self::assertNotInstanceOf(FaultTolerantExceptionMapper::class, $this->container->get(FailingExceptionMapper::class));
    }

    /** In production, we'd avoid exception shadowing */
    public function testMappersAreFaultTolerantWhenDebugModeIsFalse(): void
    {
        $this->container->compile();

        $faultTolerantMapper = self::assertLazyService($this->container->get(FailingExceptionMapper::class));
        self::assertInstanceOf(FaultTolerantExceptionMapper::class, $faultTolerantMapper);
        self::assertInstanceOf(FailingExceptionMapper::class, $faultTolerantMapper->mapper);
    }
}
