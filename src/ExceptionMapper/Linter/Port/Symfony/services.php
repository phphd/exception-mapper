<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Port\Symfony;

use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Linter\Port\LintMappingUseCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function class_exists;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    if (PhdExceptionMapperExtension::isDebugDisabled($container)) {
        return;
    }

    if (!class_exists(Command::class)) {
        return;
    }

    $services = $configurator->services();

    $services
        ->set($id = LintExceptionMapperConsoleCommand::class, $id)
        ->args([service(LintMappingUseCase::class)])
        ->autoconfigure()
    ;
};
