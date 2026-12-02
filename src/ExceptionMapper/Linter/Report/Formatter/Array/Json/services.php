<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Report\Formatter\Array\Json;

use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Linter\Report\Formatter\LintReportFormatter;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    if (PhdExceptionMapperExtension::isDebugDisabled($container)) {
        return;
    }

    $services = $configurator->services();

    $services
        ->set(LintReportFormatter::class.'<json-string>', JsonLintReportFormatter::class)
        ->arg('$arrayFormatter', service(LintReportFormatter::class.'<array>'))
        ->tag(LintReportFormatter::class, ['id' => 'json'])
    ;
};
