<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Connector\Symfony\Tests\Trait;

use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use Symfony\Component\VarExporter\LazyObjectInterface;

/**
 * @mixin TestCase
 *
 * @phpstan-require-extends TestCase
 * @psalm-require-extends TestCase
 */
trait AssertLazyService // @phpstan-ignore requireExtends.duplicate
{
    private static function assertLazyService(object $service): object
    {
        if (!PhdExceptionMapperExtension::nativeProxiesAreSupported()) {
            return self::assertLegacyLazyService($service);
        }

        self::assertFalse(self::isNativeLazyProxyInitialized($service));

        return $service;
    }

    private static function assertLegacyLazyService(object $service): object
    {
        self::assertInstanceOf(LazyObjectInterface::class, $service);
        self::assertFalse($service->isLazyObjectInitialized());

        return $service->initializeLazyObject();
    }

    /**
     * {@see ReflectionClass::isUninitializedLazyObject()} is available as of PHP 8.4
     *
     * @psalm-suppress UndefinedMethod
     *
     * @noinspection PhpElementIsNotAvailableInCurrentPhpVersionInspection
     */
    private static function isNativeLazyProxyInitialized(object $service): bool
    {
        return !(new ReflectionClass($service))->isUninitializedLazyObject($service); // @phpstan-ignore method.notFound
    }
}
