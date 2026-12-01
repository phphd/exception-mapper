<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Blueprint;

use ArrayIterator;
use Iterator;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\ObjectExceptionMatcherBlueprintRegistry;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Iterable\Blueprint\CascadeIterableExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Object\Blueprint\CascadeObjectExceptionMatcherBlueprint;

/** @internal */
final class CascadeValueExceptionMatcherBlueprint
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

    /** @return ?Iterator<int,ExceptionMatcher> */
    public function bind(ExceptionMatcherNode $embracingNode): ?Iterator
    {
        if (null !== $objectNode = $this->cascadeObjectBlueprint->bind($embracingNode)) {
            return new ArrayIterator([$objectNode]);
        }

        if (null !== $itemsMatcherIterator = $this->cascadeIterableBlueprint->bind($embracingNode)) {
            return $itemsMatcherIterator->getIterator();
        }

        return null;
    }
}
