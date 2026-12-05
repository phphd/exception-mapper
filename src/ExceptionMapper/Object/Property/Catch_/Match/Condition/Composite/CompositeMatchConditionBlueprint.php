<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Composite;

use Iterator;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\MatchConditionBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\MatchCondition;
use PhPhD\ExceptionMapper\Util\Iterator\MemoizingIteratorAggregate;
use Throwable;

/**
 * @internal
 *
 * @implements MatchConditionBlueprint<Throwable>
 */
final class CompositeMatchConditionBlueprint implements MatchConditionBlueprint
{
    public function __construct(
        /** @var iterable<MatchConditionBlueprint<Throwable>> */
        public readonly iterable $prints,
    ) {
    }

    public function instantiateFor(ExceptionMatcherNode $node): CompositeMatchCondition
    {
        return new CompositeMatchCondition(new MemoizingIteratorAggregate($this->conditions($node)));
    }

    /** @return Iterator<MatchConditionBlueprint<Throwable>> */
    public function getLeafPrints(): Iterator
    {
        foreach ($this->prints as $print) {
            if ($print instanceof self) {
                yield from $print->getLeafPrints();
            } else {
                yield $print;
            }
        }
    }

    /** @return Iterator<MatchCondition<Throwable>> */
    private function conditions(ExceptionMatcherNode $node): Iterator
    {
        foreach ($this->prints as $print) {
            yield $print->instantiateFor($node);
        }
    }
}
