<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry;

use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;

/**
 * @api
 *
 * @template T of object
 */
interface ObjectExceptionMatcherBlueprintRegistry
{
    /**
     * @param class-string<T> $className
     *
     * @return null|ObjectExceptionMatcherBlueprint<T>
     */
    public function getMatcherBlueprint(string $className): ?ObjectExceptionMatcherBlueprint;
}
