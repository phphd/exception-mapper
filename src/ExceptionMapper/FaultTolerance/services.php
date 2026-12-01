<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\FaultTolerance;

use PhPhD\ExceptionMapper\ExceptionMapper;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    $container
        ->registerForAutoconfiguration(ExceptionMapper::class)
        ->addTag(FaultTolerantExceptionMapper::class)
    ;
};
