<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\FaultTolerance\Tests;

use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\FaultTolerance\FaultTolerantExceptionMapper;
use PhPhD\ExceptionMapper\FaultTolerance\Tests\Stub\FailingExceptionMapper;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * @covers \PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension
 * @covers \PhPhD\ExceptionMapper\FaultTolerance\FaultTolerantExceptionMapperDecorationCompilerPass
 *
 * @internal
 */
final class FaultTolerantExceptionMapperDecorationCompilerPassUnitTest extends TestCase
{
    private ContainerBuilder $container;

    protected function setUp(): void
    {
        parent::setUp();

        $this->container = (new PhdExceptionMapperExtension())->getContainer([
            'kernel.environment' => 'test',
            'kernel.build_dir' => __DIR__.'/var',
            'kernel.debug' => false,
        ]);

        $this->container
            ->register(FailingExceptionMapper::class, FailingExceptionMapper::class)
            ->setAutoconfigured(autoconfigured: true)
            ->setPublic(boolean: true)
        ;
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

        self::assertInstanceOf(FaultTolerantExceptionMapper::class, $this->container->get(FailingExceptionMapper::class));
    }
}
