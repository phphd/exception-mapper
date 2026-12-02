<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance;

use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    $services = $configurator->services();

    $services
        ->set($id = FaultTolerantExceptionMappingCompilerMiddleware::class, $id)
        ->arg('$errorReporter', PhdExceptionMapperExtension::isFaultTolerantMode($container) ? service('logger')->nullOnInvalid() : null)
        ->tag('monolog.logger', ['channel' => PhdExceptionMapperExtension::LOGGER_CHANNEL])
    ;
};
