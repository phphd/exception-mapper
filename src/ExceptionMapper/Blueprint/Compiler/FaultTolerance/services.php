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
        ->set($id = FaultTolerantExceptionMappingCompilerSetupMiddleware::class, $id)
        ->arg('$errorReporter', PhdExceptionMapperExtension::isFaultTolerantMode($container) ? service('logger')->nullOnInvalid() : null)
        ->tag('monolog.logger', ['channel' => PhdExceptionMapperExtension::LOGGER_CHANNEL])
    ;

    if (!PhdExceptionMapperExtension::isFaultTolerantMode($container)) {
        return;
    }

    $services = $configurator->services();

    $services
        ->set(FaultTolerantExceptionMappingCompiler::class)
        ->abstract()
        ->args([service('.inner'), service('logger')->nullOnInvalid()])
        ->tag('monolog.logger', ['channel' => PhdExceptionMapperExtension::LOGGER_CHANNEL]);
};
