<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Delegating\DelegatingExceptionMappingCompilerMiddleware;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerMiddleware;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\tagged_locator;

return static function (ContainerConfigurator $configurator): void {
    $services = $configurator->services();

    $services
        ->set(
            ExceptionMappingCompilerMiddleware::class.'<'.EagerExceptionMappingCompiler::class.'>',
            DelegatingExceptionMappingCompilerMiddleware::class,
        )
        ->arg('$middlewareLocator', tagged_locator(ExceptionMappingCompilerMiddleware::class.'<'.EagerExceptionMappingCompiler::class.'>', 'id'))
    ;
};
