<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormat;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\ConstraintViolationFormatServices;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Exception\ValidationFailedException;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    if (false === $container->getParameter('phd_exception_mapper.validator_available')) {
        return;
    }

    $services = $configurator->services();

    $services->alias(
        ExceptionMatchFormatFormatter::class.'<'.ViolationsEmbeddedException::class.','.ConstraintViolationListInterface::class.'>',
        ViolationsEmbeddedExceptionFormatter::class,
    );

    $services->alias(
        ExceptionMatchFormatFormatter::class.'<'.ValidationFailedException::class.','.ConstraintViolationListInterface::class.'>',
        ViolationsEmbeddedExceptionFormatter::class,
    );

    $services
        ->set($id = ViolationsEmbeddedExceptionFormatter::class, $id)
        ->tag(ExceptionMatchFormatFormatter::class, ['id' => $id])
        ->tag(ExceptionMatchFormatFormatter::class.'<'.ViolationsEmbeddedException::class.','.ConstraintViolationListInterface::class.'>', ['id' => $id])
        ->tag(ExceptionMatchFormatFormatter::class.'<'.ValidationFailedException::class.','.ConstraintViolationListInterface::class.'>', ['id' => $id])
    ;

    $services
        ->set($id = ViolationsEmbeddedExceptionFormat::class, $id)
        ->abstract()
        ->tag(ExceptionMatchFormat::class)
        ->tag(ExceptionMatchFormat::class.'<'.ConstraintViolationListInterface::class.','.ConstraintViolationFormatServices::class.'>')
    ;
};
