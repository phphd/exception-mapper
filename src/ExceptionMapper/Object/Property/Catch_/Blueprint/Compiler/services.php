<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorating\DecoratingExceptionMappingCompilerDecoratorInjector;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecoratorInjector;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionWrappingExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Autoload\ConstantsClassLoader;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\MatchConditionCompiler;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterClassGenericNameUnion;
use ReflectionAttribute;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Throwable;

use function Symfony\Component\DependencyInjection\Loader\Configurator\inline_service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\tagged_locator;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    $services = $configurator->services();

// // --- REMOVE --- //
//
//    $services
//        ->set(
//            ExceptionMappingCompiler::class.'<'.ReflectionAttribute::class.'<'.Catch_::class.'>,'.CatchExceptionMatcherBlueprint::class.'>',
//            CatchExceptionMappingCompiler::class,
//        )
//        ->arg('$matchConditionCompiler', service(MatchConditionCompiler::class.'<'.Throwable::class.'>'))
//        ->arg('$exceptionFormatterRegistry', tagged_locator(ExceptionMatchFormatter::class, 'id'))
//        ->arg('$formatterClassGenericNameRegistry', tagged_locator(ExceptionMatchFormatterClassGenericNameUnion::class, 'id'))
//        // #[Catch_] compilation requires mapping constants loaded
//        ->configurator(service(ConstantsClassLoader::class))
//    ;

    $services
        ->stack(
            ExceptionMappingCompiler::class.'<'.ReflectionAttribute::class.'<'.Catch_::class.'>,'.CatchExceptionMatcherBlueprint::class.'>',
            array_values(array_filter([
                PhdExceptionMapperExtension::isFaultTolerantMode($container)
                    ? service(FaultTolerantExceptionMappingCompiler::class)
                    : null,
                service(ExceptionWrappingExceptionMappingCompiler::class),
                inline_service(CatchExceptionMappingCompiler::class)
                    ->args([
                        service(MatchConditionCompiler::class.'<'.Throwable::class.'>'),
                        tagged_locator(ExceptionMatchFormatter::class, 'id'),
                        tagged_locator(ExceptionMatchFormatterClassGenericNameUnion::class, 'id'),
                    ])
                    // #[Catch_] compilation requires mapping constants loaded
                    ->configurator(service(ConstantsClassLoader::class))
            ]))
        );
};
