<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorating\DecoratingExceptionMappingCompilerDecoratorInjector;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecoratorInjector;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionWrappingExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompilerSetupMiddleware;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\CascadePropertyExceptionMatcherBlueprint;
use ReflectionClass;
use ReflectionProperty;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\inline_service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    $services = $configurator->services();

// // --- REMOVE --- //
//    $services
//        ->set(
//            ExceptionMappingCompiler::class.'<'.ReflectionClass::class.','.ObjectExceptionMatcherBlueprint::class.'>',
//            ObjectExceptionMappingCompiler::class,
//        )->arg('$propertyCompiler', service(ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>'))->arg('$cascadePropertyCompiler', service(ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.CascadePropertyExceptionMatcherBlueprint::class.'>'))
//        ->call('enwrap', [service(FaultTolerantExceptionMappingCompilerMiddleware::class)], returnsClone: true)
//    ;

    $services
        ->stack(
            ExceptionMappingCompiler::class.'<'.ReflectionClass::class.','.ObjectExceptionMatcherBlueprint::class.'>',
            array_filter([
                PhdExceptionMapperExtension::isFaultTolerantMode($container)
                    ? service(FaultTolerantExceptionMappingCompiler::class)
                    : null,
                service(ExceptionWrappingExceptionMappingCompiler::class),
                inline_service(ObjectExceptionMappingCompiler::class)
                    ->args([
                        service(ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>'),
                        service(ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.CascadePropertyExceptionMatcherBlueprint::class.'>'),
                    ]),
            ])
        );
};
