<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerReferenceNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Linter\Class\ClassMappingLinter;
use PhPhD\ExceptionMapper\Linter\Class\DefectCollector\CompilationDefectCollectingCompilerDeriver;
use PhPhD\ExceptionMapper\Linter\Class\DefectCollector\CompilationDefectCollector;
use PhPhD\ExceptionMapper\Linter\Report\LintReport;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Util\Log\SpyLogger;
use ReflectionClass;
use ReflectionProperty;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    if (PhdExceptionMapperExtension::isDebugDisabled($container)) {
        return;
    }

    $services = $configurator->services();

    $services
        ->set(MappingLinter::class.'<class-string,'.LintReport::class.'>', ClassMappingLinter::class)
        ->arg('$objectPrintCompiler', service(ClassMappingLinter::class.'::$objectPrintCompiler'))
        ->arg('$propertyPrintCompiler', service(ClassMappingLinter::class.'::$propertyPrintCompiler'))
        ->arg('$compilationDefectCollector', service(CompilationDefectCollector::class))
        ->tag(MappingLinter::class, ['id' => 'class-string'])
    ;
    $services // Lint-mode object print compiler
        ->set(ClassMappingLinter::class.'::$objectPrintCompiler', ExceptionMappingCompiler::class)
        ->factory([
            service(ExceptionMappingCompilerReferenceNode::class.'<'.EagerExceptionMappingCompiler::class.'<'.ReflectionClass::class.','.ObjectExceptionMatcherBlueprint::class.'>'.'>'),
            'deriveWith',
        ])->args([
            service(CompilationDefectCollectingCompilerDeriver::class),
        ])
    ;
    $services // Lint-mode property print compiler
        ->set(ClassMappingLinter::class.'::$propertyPrintCompiler', ExceptionMappingCompiler::class)
        ->factory([
            service(ExceptionMappingCompilerReferenceNode::class.'<'.EagerExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>'.'>'),
            'deriveWith',
        ])->args([
            service(CompilationDefectCollectingCompilerDeriver::class),
        ])
    ;
    $services
        ->set($id = CompilationDefectCollectingCompilerDeriver::class, $id)
        ->args([service(CompilationDefectCollector::class.'::$compilationLogger')])
    ;
    $services
        ->set($id = CompilationDefectCollector::class, $id)
        ->arg('$compilationLogger', service(CompilationDefectCollector::class.'::$compilationLogger'))
    ;
    // Linter's own logger to collect compilation errors
    $services->set(CompilationDefectCollector::class.'::$compilationLogger', SpyLogger::class);
};
