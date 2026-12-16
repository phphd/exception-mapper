<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompilerMiddleware;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Linter\Class\ClassMappingLinter;
use PhPhD\ExceptionMapper\Linter\Class\CompilationDefectCollector;
use PhPhD\ExceptionMapper\Linter\Report\LintReport;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\CompilingObjectExceptionMatcherBlueprintRegistry;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Util\Log\SpyLogger;
use ReflectionClass;
use ReflectionProperty;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\inline_service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    if (PhdExceptionMapperExtension::isDebugDisabled($container)) {
        return;
    }

    $services = $configurator->services();

    $services
        ->set(MappingLinter::class.'<class-string,'.LintReport::class.'>', ClassMappingLinter::class)
        ->arg(
            '$printRegistry',
            inline_service(CompilingObjectExceptionMatcherBlueprintRegistry::class)
                ->arg('$compiler', service(ClassMappingLinter::class.'::$objectCompiler')),
        )->arg('$objectCompiler', service(ClassMappingLinter::class.'::$objectCompiler'))
        ->arg('$propertyCompiler', service(ClassMappingLinter::class.'::$propertyCompiler'))
        ->arg('$compilationDefectCollector', service(CompilationDefectCollector::class))
        ->tag(MappingLinter::class, ['id' => 'class-string'])
    ;

    $services // Lint-mode compiler - collects and reports mapping problems
        ->set(ClassMappingLinter::class.'::$objectCompiler', ExceptionMappingCompiler::class)
        ->factory([service(FaultTolerantExceptionMappingCompilerMiddleware::class.'<'.CompilationDefectCollector::class.'>'), 'wrap'])
        ->args([
            inline_service(ExceptionMappingCompiler::class)
                ->factory([
                    service(ExceptionMappingCompiler::class.'<'.ReflectionClass::class.','.ObjectExceptionMatcherBlueprint::class.'>'),
                    'enwrap',
                ])
                ->args([service(FaultTolerantExceptionMappingCompilerMiddleware::class.'<'.CompilationDefectCollector::class.'>')]),
        ])
    ;

    $services // Lint-mode property compiler
        ->set(ClassMappingLinter::class.'::$propertyCompiler', ExceptionMappingCompiler::class)
        ->factory([service(FaultTolerantExceptionMappingCompilerMiddleware::class.'<'.CompilationDefectCollector::class.'>'), 'wrap'])
        ->args([
            inline_service(ExceptionMappingCompiler::class)
                ->factory([
                    service(ExceptionMappingCompiler::class.'<'.ReflectionProperty::class.','.PropertyExceptionMatcherBlueprint::class.'>'),
                    'enwrap',
                ])
                ->args([service(FaultTolerantExceptionMappingCompilerMiddleware::class.'<'.CompilationDefectCollector::class.'>')]),
        ])
    ;

    $services
        ->set(FaultTolerantExceptionMappingCompilerMiddleware::class.'<'.CompilationDefectCollector::class.'>', FaultTolerantExceptionMappingCompilerMiddleware::class)
        ->args([service(CompilationDefectCollector::class.'::$compilationLogger')])
    ;

    $services
        ->set($id = CompilationDefectCollector::class, $id)
        ->arg('$compilationLogger', service(CompilationDefectCollector::class.'::$compilationLogger'))
    ;

    // Linter's own logger to collect compilation errors
    $services->set(CompilationDefectCollector::class.'::$compilationLogger', SpyLogger::class);
};
