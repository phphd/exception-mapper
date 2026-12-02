<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Port\Symfony\Formatter;

use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Linter\Report\Formatter\LintReportFormatter;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function class_exists;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    if (PhdExceptionMapperExtension::isDebugDisabled($container)) {
        return;
    }

    if (!class_exists(Command::class)) {
        return;
    }

    $services = $configurator->services();

    $services
        ->set($id = ConsoleLintReportFormatter::class, $id)
        ->tag(LintReportFormatter::class, ['id' => 'console'])
    ;
};
