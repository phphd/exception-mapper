<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Blueprint;

use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\ObjectExceptionMatcherBlueprintRegistry;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Iterable\Blueprint\CascadeIterableExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Object\Blueprint\CascadeObjectExceptionMatcherBlueprint;

/**
 * @internal
 *
 * @implements ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcher>
 */
final class CascadeExceptionMatcherBlueprint implements ExceptionMatcherBlueprint
{
    private readonly CascadeObjectExceptionMatcherBlueprint $cascadeObjectBlueprint;

    private readonly CascadeIterableExceptionMatcherBlueprint $cascadeIterableBlueprint;

    /**
     * @api
     *
     * @param ObjectExceptionMatcherBlueprintRegistry<object> $printRegistry
     */
    public function __construct(ObjectExceptionMatcherBlueprintRegistry $printRegistry)
    {
        $this->cascadeObjectBlueprint = new CascadeObjectExceptionMatcherBlueprint($printRegistry);
        $this->cascadeIterableBlueprint = new CascadeIterableExceptionMatcherBlueprint($this);
    }

    public function instantiateFor(ExceptionMatcherNode $embracingNode): ?ExceptionMatcher
    {
        return $this->cascadeObjectBlueprint->instantiateFor($embracingNode)
            ?? $this->cascadeIterableBlueprint->instantiateFor($embracingNode);
    }
}
