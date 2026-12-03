<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler;

use Closure;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorating\DecoratingExceptionMappingCompilerMiddleware;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerMiddleware;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use ReflectionAttribute;
use ReflectionProperty;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    $services = $configurator->services();

    /** @var Closure(class-string):((bool|class-string)) $hintLazy */
    $hintLazy = $container->get('phd_exception_mapper.hint_lazy_proxy');

    $services
        ->set(
            ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>',
            PropertyExceptionMappingCompiler::class,
        )->args([
            service(ExceptionMappingCompiler::class.'<'.ReflectionAttribute::class.'<'.Catch_::class.'>,'.CatchExceptionMatcherBlueprint::class.'>'),
        ])
        // Better when lazy, since ObjectExceptionMappingCompiler doesn't always reach it.
        ->lazy($hintLazy(ExceptionMappingCompiler::class))
    ;

    $services
        ->set(ExceptionMappingCompilerMiddleware::class.'<'.PropertyEagerExceptionMappingCompiler::class.'>', DecoratingExceptionMappingCompilerMiddleware::class)
        ->arg('$decoratorClass', PropertyEagerExceptionMappingCompiler::class)
        ->tag(ExceptionMappingCompilerMiddleware::class.'<'.EagerExceptionMappingCompiler::class.'>', ['id' => PropertyExceptionMappingCompiler::class])
    ;
};
