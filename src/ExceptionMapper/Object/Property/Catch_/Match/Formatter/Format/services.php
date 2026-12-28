<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $configurator, ContainerBuilder $container): void {
    $container
        ->registerForAutoconfiguration(ExceptionMatchFormatFormatter::class)
        ->addTag(ExceptionMatchFormatFormatter::class)
    ;
    $container
        ->registerForAutoconfiguration(ExceptionMatchFormat::class)
        ->addTag(ExceptionMatchFormat::class);
};
