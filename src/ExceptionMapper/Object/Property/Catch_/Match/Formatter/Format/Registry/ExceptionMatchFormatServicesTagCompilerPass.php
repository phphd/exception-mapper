<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\Registry;

use Generator;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormat;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\Compiler\ServiceLocatorTagPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;

use function array_keys;

/** @internal */
final class ExceptionMatchFormatServicesTagCompilerPass implements CompilerPassInterface
{
    /**
     * After every before-optimization pass (default for passes): they may adjust the format tags.
     * Before {@see ServiceLocatorTagPass} (0): services must be tagged before tagged locators are built.
     */
    public const PRIORITY = 100;

    public function process(ContainerBuilder $container): void
    {
        foreach ($this->getFormatServiceDefinitions($container) as $format) {
            $formatServicesType = $format->tagGenericClassName()->getServicesType();

            $formatServices = new ExceptionMatchFormatServicesServiceDefinition($container->findDefinition($formatServicesType));
            $formatServices->addServicesTag($format->getFormatClass());

            $format->exclude();
        }
    }

    /** @return Generator<ExceptionMatchFormatServiceDefinition> */
    private function getFormatServiceDefinitions(ContainerBuilder $container): Generator
    {
        foreach (array_keys($container->findTaggedServiceIds(ExceptionMatchFormat::class, false)) as $formatId) {
            yield new ExceptionMatchFormatServiceDefinition($container->getDefinition($formatId), $formatId);
        }
    }
}
