<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Tests\Stub\Cart;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchNormalizedFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\ConstraintViolationFormatServices;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\Compiler\ResolveInstanceofConditionalsPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\Validator\ConstraintViolationInterface;

/** @internal */
final class OutOfStockExceptionMatchFormatterCompilerPass implements CompilerPassInterface
{
    /** Must outrank {@see ResolveInstanceofConditionalsPass} (100) for interface autoconfiguration to work */
    public const PRIORITY = 105;

    public function process(ContainerBuilder $container): void
    {
        $container->setAlias(
            ExceptionMatchNormalizedFormatter::class.'<'.OutOfStockProductException::class.','.ConstraintViolationInterface::class.'>',
            OutOfStockExceptionMatchFormatter::class,
        );

        $container->setDefinition(
            OutOfStockExceptionMatchFormatter::class,
            new Definition(OutOfStockExceptionMatchFormatter::class, [new Reference(ConstraintViolationFormatServices::class)]),
        )->setAutoconfigured(autoconfigured: true);
    }
}
