<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Defaulting\DefaultingExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchNormalizedFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\Adapter\ExceptionMatchNormalizingFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatServices;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\PortedExceptionMatchFormatter;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Throwable;

use function Symfony\Component\DependencyInjection\Loader\Configurator\inline_service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\tagged_locator;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    if (false === $container->getParameter('phd_exception_mapper.validator_available')) {
        return;
    }

    $services = $configurator->services();

    $services
        ->set(
            ExceptionMatchNormalizedFormatter::class.'<*,'.ConstraintViolationInterface::class.'|'.ConstraintViolationListInterface::class.'>',
            DefaultingExceptionMatchFormatter::class
        )->args([
            inline_service(ExceptionMatchNormalizingFormatter::class,)
                ->args([
                    inline_service(PortedExceptionMatchFormatter::class),
                    tagged_locator(ExceptionMatchFormatServices::class, 'format'),
                ]),
            service(ExceptionMatchNormalizedFormatter::class.'<'.Throwable::class.','.ConstraintViolationInterface::class.'>'),
        ])
    ;

    $services
        ->set($id = ConstraintViolationFormatServices::class, $id)
        ->args([
            service('phd_exception_mapper.translator')
                ->nullOnInvalid(),
        ])
    ;
};
