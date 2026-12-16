<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    if (!PhdExceptionMapperExtension::isFaultTolerantMode($container)) {
        return;
    }

    $services = $configurator->services();

    $services
        ->stack( // Common decorators for all compilers
            ExceptionMappingCompilerDecorator::class.'<*>',
            [
                service(FaultTolerantExceptionMappingCompiler::class),
            ],
        )
    ;
};
