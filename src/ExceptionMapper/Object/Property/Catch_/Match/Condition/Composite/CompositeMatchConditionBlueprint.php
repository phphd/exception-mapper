<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Composite;

use Iterator;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\MatchConditionBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\MatchCondition;
use PhPhD\ExceptionMapper\Util\Iterator\MemoizingIteratorAggregate;
use Throwable;

use function iterator_count;

/**
 * @internal
 *
 * @template TException of Throwable
 *
 * @implements MatchConditionBlueprint<TException>
 */
final class CompositeMatchConditionBlueprint implements MatchConditionBlueprint
{
    public function __construct(
        /** @var iterable<MatchConditionBlueprint<TException>> */
        public readonly iterable $prints,
    ) {
    }

    /** @return CompositeMatchCondition<TException> */
    public function instantiateFor(ExceptionMatcherNode $node): CompositeMatchCondition
    {
        return new CompositeMatchCondition(new MemoizingIteratorAggregate($this->conditions($node)));
    }

    public function forceCompleteCompilation(): int
    {
        return iterator_count($this->getLeafPrintsDFS());
    }

    /** @return Iterator<MatchConditionBlueprint<TException>> */
    private function getLeafPrintsDFS(): Iterator
    {
        foreach ($this->prints as $print) {
            if ($print instanceof self) {
                /** @phpstan-var self<TException> $print */
                yield from $print->getLeafPrintsDFS();
            } else {
                yield $print;
            }
        }
    }

    /** @return Iterator<MatchCondition<TException>> */
    private function conditions(ExceptionMatcherNode $node): Iterator
    {
        foreach ($this->prints as $print) {
            yield $print->instantiateFor($node);
        }
    }
}
