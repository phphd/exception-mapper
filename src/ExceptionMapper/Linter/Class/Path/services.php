<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Class\Path;

use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Linter\Class\Path\Discovery\ClassNameDiscovery;
use PhPhD\ExceptionMapper\Linter\MappingLinter;
use PhPhD\ExceptionMapper\Linter\Report\LintReport;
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
        ->set(MappingLinter::class.'<path-string,'.LintReport::class.'>', ClassPathMappingLinter::class)
        ->arg('$classNameDiscovery', inline_service(ClassNameDiscovery::class))
        ->arg('$classMappingLinter', service(MappingLinter::class.'<class-string,'.LintReport::class.'>'))
        ->tag(MappingLinter::class, ['id' => 'path-string'])
    ;
};
