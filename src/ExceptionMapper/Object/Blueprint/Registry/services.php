<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\CompilingObjectExceptionMatcherBlueprintRegistry;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\Memory\MemoizingObjectExceptionMatcherBlueprintRegistry;
use ReflectionClass;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator): void {
    $services = $configurator->services();

    $services
        ->set($id = MemoizingObjectExceptionMatcherBlueprintRegistry::class, $id)
        ->decorate(ObjectExceptionMatcherBlueprintRegistry::class)
        ->args([service('.inner')])
        ->tag('kernel.reset', ['method' => 'clear'])
    ;

    $services
        ->set(ObjectExceptionMatcherBlueprintRegistry::class, CompilingObjectExceptionMatcherBlueprintRegistry::class)
        ->args([service(ExceptionMappingCompiler::class.'<'.ReflectionClass::class.','.ObjectExceptionMatcherBlueprint::class.'>')])
    ;
};
