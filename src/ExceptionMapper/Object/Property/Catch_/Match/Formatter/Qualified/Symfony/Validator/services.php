<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\EvaluatingExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatServices;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\FallingBackExceptionMatchFormatter;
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
            ExceptionMatchFormatter::class.'<*,'.ConstraintViolationInterface::class.'|'.ConstraintViolationListInterface::class.'>',
            EvaluatingExceptionMatchFormatter::class,
        )->args([
            inline_service(FallingBackExceptionMatchFormatter::class)
                ->args([
                    inline_service(PortedExceptionMatchFormatter::class),
                    service(ExceptionMatchFormatFormatter::class.'<'.Throwable::class.','.ConstraintViolationInterface::class.'>'),
                ]),
            tagged_locator(ExceptionMatchFormatServices::class, 'format'),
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
