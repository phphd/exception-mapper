<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Exception\ServiceCircularReferenceException;

use function array_fill_keys;
use function array_keys;

/** @internal */
final class ServiceAliasIds
{
    public function __construct(
        /** @var array<string> */
        private readonly array $serviceIds,
    ) {
    }

    /** @return array<string,list<string>> [service id => alias ids] */
    public function __invoke(ContainerBuilder $container): array
    {
        $aliasIdsByServiceId = array_fill_keys($this->serviceIds, []);

        foreach (array_keys($container->getAliases()) as $aliasId) {
            $serviceId = $this->aliasTarget($container, $aliasId);

            if (!isset($aliasIdsByServiceId[$serviceId])) {
                continue;
            }

            $aliasIdsByServiceId[$serviceId][] = $aliasId;
        }

        return $aliasIdsByServiceId;
    }

    private function aliasTarget(ContainerBuilder $container, string $aliasId): string
    {
        $aliasChain = [];
        $serviceId = $aliasId;

        while ($container->hasAlias($serviceId)) {
            if (isset($aliasChain[$serviceId])) {
                throw new ServiceCircularReferenceException($serviceId, [...array_keys($aliasChain), $serviceId]);
            }

            $aliasChain[$serviceId] = true;
            $serviceId = (string)$container->getAlias($serviceId);
        }

        return $serviceId;
    }
}
