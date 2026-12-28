<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchNormalizedFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormat;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\ConstraintViolationFormatServices;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Throwable;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    if (false === $container->getParameter('phd_exception_mapper.validator_available')) {
        return;
    }

    $services = $configurator->services();

    $services
        ->set(ExceptionMatchFormatter::class.'<'.Throwable::class.','.ConstraintViolationInterface::class.'>', $id = Violation::class)
        ->tag(ExceptionMatchFormatter::class, ['id' => $id])
        ->tag(ExceptionMatchFormatter::class.'<'.Throwable::class.','.ConstraintViolationFormat::class.'>', ['id' => $id])
    ;

    $services
        ->set($id = ConstraintViolationFormat::class, $id)
        ->abstract()
        ->tag(ExceptionMatchFormat::class)
        ->tag(ExceptionMatchFormat::class.'<'.ConstraintViolationInterface::class.','.ConstraintViolationFormatServices::class.'>')
    ;

    // $services
    //     ->set(ExceptionMatchFormatter::class.'<'.Throwable::class.','.ConstraintViolationInterface::class.'>', EvaluatingExceptionMatchFormatter::class)
    //     ->args([
    //         service(ExceptionMatchFormatFormatter::class.'<'.Throwable::class.','.ConstraintViolationInterface::class.'>'),
    //         tagged_locator(ExceptionMatchFormatServices::class, 'format'),
    //     ])
    //     ->tag(ExceptionMatchFormatter::class, ['id' => $id])
    //     ->tag(ExceptionMatchFormatter::class.'<'.Throwable::class.','.ConstraintViolationInterface::class.'>', ['id' => $id]);
};
