<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchTargetFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\Adapter\ExceptionMatchTargetFormatterAdapter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormat;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatter;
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

    $services
        ->set($id = ViolationsEmbeddedExceptionFormatter::class, $id)
        ->tag(ExceptionMatchFormatter::class, ['id' => $id])
        ->tag(ExceptionMatchFormatter::class.'<'.ViolationsEmbeddedException::class.','.ConstraintViolationListInterface::class.'>', ['id' => $id])
        ->tag(ExceptionMatchFormatter::class.'<'.ValidationFailedException::class.','.ConstraintViolationListInterface::class.'>', ['id' => $id])
    ;
    $services->alias(
        ExceptionMatchFormatter::class.'<'.ViolationsEmbeddedException::class.','.ConstraintViolationListInterface::class.'>',
        $id,
    );
    $services->alias(
        ExceptionMatchFormatter::class.'<'.ValidationFailedException::class.','.ConstraintViolationListInterface::class.'>',
        $id,
    );

    // $services
    //     ->set(
    //         $targetFormatterServiceId
    //             = ExceptionMatchTargetFormatter::class.'<'.ViolationsEmbeddedException::class.','.ConstraintViolationListInterface::class.'>'
    //             .'&'.ExceptionMatchTargetFormatter::class.'<'.ValidationFailedException::class.','.ConstraintViolationListInterface::class.'>',
    //         ExceptionMatchTargetFormatterAdapter::class,
    //     )->args([
    //         service($id),
    //         tagged_locator(ExceptionMatchFormatServices::class, 'format'),
    //     ])
    // ;
    //
    // $services->alias(
    //     ExceptionMatchTargetFormatter::class.'<'.ViolationsEmbeddedException::class.','.ConstraintViolationListInterface::class.'>',
    //     $targetFormatterServiceId,
    // );
    // $services->alias(
    //     ExceptionMatchTargetFormatter::class.'<'.ValidationFailedException::class.','.ConstraintViolationListInterface::class.'>',
    //     $targetFormatterServiceId,
    // );

    $services
        ->set($id = ViolationsEmbeddedExceptionFormat::class, $id)
        ->abstract()
        ->tag(ExceptionMatchFormat::class)
        ->tag(ExceptionMatchFormat::class.'<'.ConstraintViolationListInterface::class.','.ConstraintViolationFormatServices::class.'>')
    ;
};
