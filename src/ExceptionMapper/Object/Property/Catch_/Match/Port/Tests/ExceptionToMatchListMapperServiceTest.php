<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Port\Tests;

use PhPhD\ExceptionMapper\Connector\Symfony\Tests\BundleTestCase;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\Trait\AssertLazyService;
use PhPhD\ExceptionMapper\ExceptionMapper;
use PhPhD\ExceptionMapper\FaultTolerance\FaultTolerantExceptionMapper;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatchList;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Port\ExceptionToMatchListMapper;
use PhPhD\ExceptionToolkit\Unwrapper\Messenger\MessengerExceptionUnwrapper;
use Symfony\Component\HttpKernel\KernelInterface;

/**
 * @covers \PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperBundle
 * @covers \PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension
 * @covers \PhPhD\ExceptionMapper\FaultTolerance\FaultTolerantExceptionMapperDecorationCompilerPass
 *
 * @internal
 */
final class ExceptionToMatchListMapperServiceTest extends BundleTestCase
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
        $faultTolerantMapper = self::assertLazyService(self::getContainer()->get(ExceptionMapper::class.'<'.ExceptionMatchList::class.'>'));
        self::assertInstanceOf(FaultTolerantExceptionMapper::class, $faultTolerantMapper);
        self::assertInstanceOf(ExceptionToMatchListMapper::class, $faultTolerantMapper->mapper);
    }

    public function testExceptionUnwrapper(): void
    {
        $exceptionUnwrapper = self::assertLegacyLazyService(self::getContainer()->get('phd_exception_mapper.exception_unwrapper'));
        self::assertInstanceOf(MessengerExceptionUnwrapper::class, $exceptionUnwrapper);
    }
}
