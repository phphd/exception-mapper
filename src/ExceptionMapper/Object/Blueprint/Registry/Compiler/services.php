<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\CascadePropertyExceptionMatcherBlueprint;
use ReflectionClass;
use ReflectionProperty;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function array_filter;
use function array_values;
use function PhPhD\ExceptionMapper\Connector\Symfony\aliasTo;
use function Symfony\Component\DependencyInjection\Loader\Configurator\inline_service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    $services = $configurator->services();

    /** @var PhdExceptionMapperExtension $extension */
    $extension = $container->get(PhdExceptionMapperExtension::class);

    $services
        ->stack(
            ExceptionMappingCompiler::class.'<'.ReflectionClass::class.','.ObjectExceptionMatcherBlueprint::class.'>',
            array_values(array_filter([
                PhdExceptionMapperExtension::isFaultTolerantMode($container)
                    ? inline_service()->parent(ExceptionMappingCompilerDecorator::class.'<*>')
                    : null,
                inline_service(ObjectExceptionMappingCompiler::class)
                    ->args([
                        // #[Autowire(lazy: ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>')]
                        '$propertyCompiler' => service(ObjectExceptionMappingCompiler::class.'::$propertyCompiler'),
                        // #[Autowire(lazy: ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.CascadePropertyExceptionMatcherBlueprint::class.'>')]
                        '$cascadePropertyCompiler' => service(ObjectExceptionMappingCompiler::class.'::$cascadePropertyCompiler'),
                    ]),
            ])),
        )
    ;
    $propertyCompiler = $services
        ->set(ObjectExceptionMappingCompiler::class.'::$propertyCompiler', ExceptionMappingCompiler::class)
        ->lazy($extension->hintLazy())
    ;
    aliasTo(ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>')($propertyCompiler);

    $cascadePropertyCompiler = $services
        ->set(ObjectExceptionMappingCompiler::class.'::$cascadePropertyCompiler', ExceptionMappingCompiler::class)
        ->lazy($extension->hintLazy())
    ;
    aliasTo(ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.CascadePropertyExceptionMatcherBlueprint::class.'>')($cascadePropertyCompiler);
};
