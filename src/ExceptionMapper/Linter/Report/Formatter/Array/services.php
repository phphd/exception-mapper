<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Report\Formatter\Array;

use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Linter\Report\Formatter\LintReportFormatter;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    if (PhdExceptionMapperExtension::isDebugDisabled($container)) {
        return;
    }

    $services = $configurator->services();

    $services
        ->set(LintReportFormatter::class.'<array>', ArrayLintReportFormatter::class)
        ->tag(LintReportFormatter::class, ['id' => 'array'])
    ;
};
