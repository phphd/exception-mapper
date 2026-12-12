<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Port\Symfony\Validator;

use PhPhD\ExceptionMapper\Connector\Symfony\Tests\BundleTestCase;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\Trait\AssertLazyService;
use PhPhD\ExceptionMapper\ExceptionMapper;
use PhPhD\ExceptionMapper\FaultTolerance\FaultTolerantExceptionMapper;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Validator\ConstraintViolationListInterface;

/**
 * @covers \PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperBundle
 * @covers \PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension
 * @covers \PhPhD\ExceptionMapper\FaultTolerance\FaultTolerantExceptionMapperDecorationCompilerPass
 *
 * @internal
 */
final class ExceptionToViolationListMapperServiceTest extends BundleTestCase
{
    use AssertLazyService;

    private const KERNEL_OPTIONS = [
        'debug' => false,
    ];

    /** @param array<array-key,mixed> $options */
    protected static function createKernel(array $options = []): KernelInterface
    {
        return parent::createKernel(self::KERNEL_OPTIONS + $options);
    }

    public function testExceptionMapperService(): void
    {
        $faultTolerantMapper = self::assertLazyService(self::getContainer()->get(ExceptionMapper::class.'<'.ConstraintViolationListInterface::class.'>'));
        self::assertInstanceOf(FaultTolerantExceptionMapper::class, $faultTolerantMapper);
        self::assertInstanceOf(ExceptionToViolationListMapper::class, $faultTolerantMapper->mapper);
    }
}
