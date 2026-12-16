<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Port;

use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\ExceptionMapper;
use PhPhD\ExceptionMapper\FaultTolerance\FaultTolerantExceptionMapper;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\ObjectExceptionMatcherBlueprintRegistry;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatchList;
use PhPhD\ExceptionToolkit\Unwrapper\ExceptionUnwrapper;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    $services = $configurator->services();

    /** @var PhdExceptionMapperExtension $extension */
    $extension = $container->get(PhdExceptionMapperExtension::class);

    $services
        ->set(ExceptionMapper::class.'<'.ExceptionMatchList::class.'>', ExceptionToMatchListMapper::class)
        ->public()
        ->args([
            service(ObjectExceptionMatcherBlueprintRegistry::class),
            service('phd_exception_mapper.exception_unwrapper'),
        ])
        ->tag(FaultTolerantExceptionMapper::class)
        ->lazy($extension->hintLazy(ExceptionMapper::class))
    ;

    $services->alias('phd_exception_mapper.exception_unwrapper', ExceptionUnwrapper::class);
};
