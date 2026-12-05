<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Delegating\DelegatingExceptionMappingCompilerDecoratorInjector;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerWalker;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\tagged_locator;

return static function (ContainerConfigurator $configurator): void {
    $services = $configurator->services();

    $services
        ->set(
            ExceptionMappingCompilerWalker::class.'<'.EagerExceptionMappingCompiler::class.'>',
            DelegatingExceptionMappingCompilerDecoratorInjector::class,
        )
        ->arg('$middlewareLocator', tagged_locator(ExceptionMappingCompilerWalker::class.'<'.EagerExceptionMappingCompiler::class.'>', 'id'))
    ;
};
