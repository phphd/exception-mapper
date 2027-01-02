<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\Target;

use Generator;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatFormatterServiceDefinition;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ServiceAliasIds;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\TagConfiguration\ExceptionMatchFormatterTagAutoconfigurationCompilerPass;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\Compiler\PriorityTaggedServiceTrait;
use Symfony\Component\DependencyInjection\Compiler\ResolveInstanceofConditionalsPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

use function array_map;
use function strval;

/** @internal */
final class ExceptionMatchTargetFormatterRegistrationCompilerPass implements CompilerPassInterface
{
    use PriorityTaggedServiceTrait;

    /**
     * After {@see ResolveInstanceofConditionalsPass} (100): autoconfigured format formatters get their base tag.
     * Before {@see ExceptionMatchFormatterTagAutoconfigurationCompilerPass} (50): it derives qualified tags from the generated ids.
     */
    public const PRIORITY = 75;

    public function process(ContainerBuilder $container): void
    {
        foreach ($this->getFormatterServiceDefinitions($container) as $formatFormatter) {
            $formatFormatter->registerTargetFormatterServiceDefinition($container);
        }
    }

    /** @return Generator<ExceptionMatchFormatFormatterServiceDefinition> */
    private function getFormatterServiceDefinitions(ContainerBuilder $container): Generator
    {
        /** @var array<string,Reference> $serviceReferences */
        $serviceReferences = $this->findAndSortTaggedServices(ExceptionMatchFormatFormatterServiceDefinition::iteratorTag(), $container);

        $aliasIdsByServiceId = (new ServiceAliasIds(array_map(strval(...), $serviceReferences)))->__invoke($container);

        foreach ($serviceReferences as $formatterId => $serviceReference) {
            yield new ExceptionMatchFormatFormatterServiceDefinition(
                $formatterId,
                $serviceId = (string)$serviceReference,
                $aliasIdsByServiceId[$serviceId],
            );
        }
    }
}
