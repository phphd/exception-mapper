<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Iterable\Blueprint;

use ArrayIterator;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Iterable\ItemOfIterableExceptionMatcherNode;

/**
 * @internal
 *
 * @implements ExceptionMatcherBlueprint<ExceptionMatcherNode,ItemOfIterableExceptionMatcherNode>
 */
final class ItemOfIterableExceptionMatcherBlueprint implements ExceptionMatcherBlueprint
{
    public function __construct(
        /** @var ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcher> */
        private readonly ExceptionMatcherBlueprint $cascadeMatcherPrint,
        private readonly int|string $key,
        private readonly mixed $item,
    ) {
    }

    public function instantiateFor(ExceptionMatcherNode $embracingNode): ?ItemOfIterableExceptionMatcherNode
    {
        /** @var ArrayIterator<int,ExceptionMatcher> $matchers */
        $matchers = new ArrayIterator();

        $itemNode = new ItemOfIterableExceptionMatcherNode($embracingNode, $this->key, $this->item, $matchers);

        if (null === $cascadeMatcher = $this->cascadeMatcherPrint->instantiateFor($itemNode)) {
            return null;
        }

        $matchers->append($cascadeMatcher);

        return $itemNode;
    }
}
