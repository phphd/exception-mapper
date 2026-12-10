<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler;

use Closure;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerReferenceNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\CascadePropertyExceptionMatcherBlueprint;
use ReflectionClass;
use ReflectionProperty;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function PhPhD\ExceptionMapper\Connector\Symfony\alias;
use function Symfony\Component\DependencyInjection\Loader\Configurator\inline_service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    $services = $configurator->services();

    /** @var Closure(class-string):((bool|class-string)) $hintLazy */
    $hintLazy = $container->get('phd_exception_mapper.hint_lazy_proxy');

    $services
        ->set(
            ExceptionMappingCompilerReferenceNode::class.'<'.ExceptionMappingCompiler::class.'<'.ReflectionClass::class.','.ObjectExceptionMatcherBlueprint::class.'>'.'>',
            ExceptionMappingCompilerReferenceNode::class,
        )->args([service(ExceptionMappingCompiler::class.'<'.ReflectionClass::class.','.ObjectExceptionMatcherBlueprint::class.'>')])
        ->share(false)
    ;

    $services
        ->stack(
            ExceptionMappingCompiler::class.'<'.ReflectionClass::class.','.ObjectExceptionMatcherBlueprint::class.'>',
            [
                inline_service()
                    ->parent(ExceptionMappingCompilerDecorator::class.'<*>'),
                inline_service(ObjectExceptionMappingCompiler::class)
                    ->args([
                        // #[Autowire(lazy: ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>')]
                        '$propertyCompiler' => service(ObjectExceptionMappingCompiler::class.'::$propertyCompiler'),

                        // #[Autowire(lazy: ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.CascadePropertyExceptionMatcherBlueprint::class.'>')]
                        '$cascadePropertyCompiler' => service(ObjectExceptionMappingCompiler::class.'::$cascadePropertyCompiler'),
                    ]),
            ],
        )
    ;
    $propertyCompiler = $services
        ->set(ObjectExceptionMappingCompiler::class.'::$propertyCompiler', ExceptionMappingCompiler::class)
        ->lazy($hintLazy(ExceptionMappingCompiler::class))
    ;
    alias(ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>')($propertyCompiler);

    $cascadePropertyCompiler = $services
        ->set(ObjectExceptionMappingCompiler::class.'::$cascadePropertyCompiler', ExceptionMappingCompiler::class)
        ->lazy($hintLazy(ExceptionMappingCompiler::class))
    ;
    alias(ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.CascadePropertyExceptionMatcherBlueprint::class.'>')($cascadePropertyCompiler);
};
