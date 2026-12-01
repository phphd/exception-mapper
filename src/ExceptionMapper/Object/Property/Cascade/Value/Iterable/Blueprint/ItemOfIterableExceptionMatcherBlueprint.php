<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Iterable\Blueprint;

use ArrayIterator;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Blueprint\CascadeValueExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Iterable\ItemOfIterableExceptionMatcherNode;

/**
 * @internal
 *
 * @implements ExceptionMatcherBlueprint<ExceptionMatcherNode,ItemOfIterableExceptionMatcherNode>
 */
final class ItemOfIterableExceptionMatcherBlueprint implements ExceptionMatcherBlueprint
{
    public function __construct(
        private readonly CascadeValueExceptionMatcherBlueprint $cascadeValuePrint,
        private readonly int|string $key,
        private readonly mixed $item,
    ) {
    }

    public function bind(ExceptionMatcherNode $embracingNode): ?ItemOfIterableExceptionMatcherNode
    {
        /** @var ArrayIterator<int,ExceptionMatcher> $matchers */
        $matchers = new ArrayIterator();

        $itemNode = new ItemOfIterableExceptionMatcherNode($embracingNode, $this->key, $this->item, $matchers);

        if (null === $cascadeMatcher = $this->cascadeValuePrint->bind($itemNode)) {
            return null;
        }

        $matchers->append($cascadeMatcher);

        return $itemNode;
    }
}
