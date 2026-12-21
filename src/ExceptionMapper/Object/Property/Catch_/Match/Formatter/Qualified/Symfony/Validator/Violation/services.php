<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\EvaluatingExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatServices;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Throwable;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\tagged_locator;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    if (false === $container->getParameter('phd_exception_mapper.validator_available')) {
        return;
    }

    $services = $configurator->services();

    $services
        ->set(
            ExceptionMatchFormatter::class.'<'.Throwable::class.','.ConstraintViolationInterface::class.'>',
            EvaluatingExceptionMatchFormatter::class,
        )->args([
            service(ExceptionMatchFormatter::class.'<'.Throwable::class.','.ConstraintViolationFormat::class.'>'),
            tagged_locator(ExceptionMatchFormatServices::class, 'format'),
        ])
    ;
    $services
        ->set(ExceptionMatchFormatter::class.'<'.Throwable::class.','.ConstraintViolationFormat::class.'>', Violation::class)
        ->tag(ExceptionMatchFormatter::class, ['id' => Violation::class])
        ->tag(ExceptionMatchFormatter::class.'<'.Throwable::class.','.ConstraintViolationFormat::class.'>', ['id' => Violation::class])
    ;
};
