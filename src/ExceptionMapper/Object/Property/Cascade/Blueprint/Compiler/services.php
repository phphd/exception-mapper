<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\Compiler;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\ObjectExceptionMatcherBlueprintRegistry;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\CascadePropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Blueprint\CascadeExceptionMatcherBlueprint;
use ReflectionProperty;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function PhPhD\ExceptionMapper\Connector\Symfony\alias;
use function Symfony\Component\DependencyInjection\Loader\Configurator\inline_service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    $services = $configurator->services();

    $services
        ->stack(
            ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.CascadePropertyExceptionMatcherBlueprint::class.'>',
            [
                inline_service()
                    ->parent(ExceptionMappingCompilerDecorator::class.'<*>'),
                inline_service(CascadePropertyExceptionMappingCompiler::class)
                    ->args([
                        inline_service(CascadeExceptionMatcherBlueprint::class)
                            ->args([
                                // Lazy, lest it creates a circular reference:
                                // #[Autowire(lazy: ObjectExceptionMatcherBlueprintRegistry::class)]
                                service(CascadeExceptionMatcherBlueprint::class.'::$printRegistry'),
                            ]),
                    ]),
            ],
        )
    ;

    $printRegistry = $services
        ->set(CascadeExceptionMatcherBlueprint::class.'::$printRegistry', ObjectExceptionMatcherBlueprintRegistry::class)
        ->lazy()
    ;
    alias(ObjectExceptionMatcherBlueprintRegistry::class)($printRegistry);
};
