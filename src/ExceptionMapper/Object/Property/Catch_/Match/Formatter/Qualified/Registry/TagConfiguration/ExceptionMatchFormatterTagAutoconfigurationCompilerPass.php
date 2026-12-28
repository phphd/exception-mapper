<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\TagConfiguration;

use Generator;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterServiceDefinition;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ServiceAliasIds;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\Compiler\PriorityTaggedServiceTrait;
use Symfony\Component\DependencyInjection\Compiler\ResolveInstanceofConditionalsPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

use function array_map;
use function strval;

/** @internal */
final class ExceptionMatchFormatterTagAutoconfigurationCompilerPass implements CompilerPassInterface
{
    use PriorityTaggedServiceTrait;

    /**
     * After {@see ResolveInstanceofConditionalsPass} (100): autoconfigured formatters get a base formatter class tag.
     * Before client's default passes (0): they see (and may adjust) the qualified class tags.
     */
    public const PRIORITY = 50;

    public function process(ContainerBuilder $container): void
    {
        foreach ($this->getFormatterServiceDefinitions($container) as $formatter) {
            $formatter->autoconfigureGenericClassTags();
        }
    }

    /** @return Generator<ExceptionMatchFormatterServiceDefinition> */
    private function getFormatterServiceDefinitions(ContainerBuilder $container): Generator
    {
        /** @var array<string,Reference> $formatterServiceReferences */
        $formatterServiceReferences = $this->findAndSortTaggedServices(ExceptionMatchFormatterServiceDefinition::iteratorTag(), $container);

        $aliasIdsByFormatterServiceId = (new ServiceAliasIds(array_map(strval(...), $formatterServiceReferences)))->__invoke($container);

        foreach ($formatterServiceReferences as $formatterId => $formatterServiceReference) {
            yield new ExceptionMatchFormatterServiceDefinition(
                $container->getDefinition($formatterServiceId = (string)$formatterServiceReference),
                $formatterId,
                $formatterServiceId,
                aliasIds: $aliasIdsByFormatterServiceId[$formatterServiceId],
            );
        }
    }
}
