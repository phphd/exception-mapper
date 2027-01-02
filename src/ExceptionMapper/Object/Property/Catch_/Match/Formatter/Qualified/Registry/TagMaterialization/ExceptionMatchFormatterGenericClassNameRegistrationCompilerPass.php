<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\TagMaterialization;

use Generator;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterGenericClassNameIntersection;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterServiceDefinition;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\TagConfiguration\ExceptionMatchFormatterTagAutoconfigurationCompilerPass;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\Compiler\PriorityTaggedServiceTrait;
use Symfony\Component\DependencyInjection\Compiler\ServiceLocatorTagPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/** @internal */
final class ExceptionMatchFormatterGenericClassNameRegistrationCompilerPass implements CompilerPassInterface
{
    use PriorityTaggedServiceTrait;

    /**
     * After {@see ExceptionMatchFormatterTagAutoconfigurationCompilerPass} and every before-optimization pass (default for passes).
     * Before {@see ServiceLocatorTagPass} (0): it collects the {@see ExceptionMatchFormatterGenericClassNameIntersection} services tagged here.
     */
    public const PRIORITY = 100;

    public function process(ContainerBuilder $container): void
    {
        foreach ($this->getFormatterServiceDefinitions($container) as $formatter) {
            $formatter->registerGenericClassNameIntersectionServiceDefinition($container);
        }
    }

    /** @return Generator<ExceptionMatchFormatterServiceDefinition> */
    private function getFormatterServiceDefinitions(ContainerBuilder $container): Generator
    {
        $formattersTag = ExceptionMatchFormatterServiceDefinition::iteratorTag();

        foreach ($this->findAndSortTaggedServices($formattersTag, $container) as $formatterId => $formatterServiceReference) {
            yield new ExceptionMatchFormatterServiceDefinition(
                $container->getDefinition($formatterServiceId = (string)$formatterServiceReference),
                (string)$formatterId,
                $formatterServiceId,
                aliasIds: null,
            );
        }
    }
}
