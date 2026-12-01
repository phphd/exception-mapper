<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Memory;

use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\ObjectExceptionMatcherBlueprintRegistry;

use function array_key_exists;

/**
 * @internal
 *
 * @template T of object
 *
 * @implements ObjectExceptionMatcherBlueprintRegistry<T>
 */
final class MemoizingObjectExceptionMatcherBlueprintRegistry implements ObjectExceptionMatcherBlueprintRegistry
{
    /** @var array<class-string<T>,null|ObjectExceptionMatcherBlueprint<T>> */
    private array $prints = [];

    /** @api */
    public function __construct(
        /** @var ObjectExceptionMatcherBlueprintRegistry<T> */
        private readonly ObjectExceptionMatcherBlueprintRegistry $registry,
    ) {
    }

    /**
     * @param class-string<T> $className
     *
     * @return null|ObjectExceptionMatcherBlueprint<T>
     */
    public function getMatcherBlueprint(string $className): ?ObjectExceptionMatcherBlueprint
    {
        if (array_key_exists($className, $this->prints)) {
            return $this->prints[$className];
        }

        return $this->prints[$className] = $this->registry->getMatcherBlueprint($className);
    }

    /** @api */
    public function clear(): void
    {
        $this->prints = [];
    }
}
