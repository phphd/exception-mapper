<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerReferenceNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use ReflectionAttribute;
use ReflectionProperty;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\inline_service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator): void {
    $services = $configurator->services();

    $services
        ->set(
            ExceptionMappingCompilerReferenceNode::class.'<'.EagerExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>'.'>',
            ExceptionMappingCompilerReferenceNode::class,
        )->args([service(EagerExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>')])
        ->share(false)
    ;

    $services
        ->set(
            EagerExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>',
            ExceptionMappingCompiler::class,
        )->factory([
            service(ExceptionMappingCompilerReferenceNode::class.'<'.ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>'.'>'),
            'deriveWith',
        ])->args([
            inline_service(PropertyEagerExceptionMappingCompilerDeriver::class)
                ->args([
                    service(EagerExceptionMappingCompiler::class.'<'.ReflectionAttribute::class.'<'.Catch_::class.'>,'.CatchExceptionMatcherBlueprint::class.'>'),
                ]),
        ])
    ;
};
