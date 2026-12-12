<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Composite;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\MatchCondition;
use Throwable;

/**
 * @internal
 *
 * @template TException of Throwable
 *
 * @implements MatchCondition<TException>
 */
final class CompositeMatchCondition implements MatchCondition
{
    public function __construct(
        /** @var iterable<MatchCondition<TException>> */
        private readonly iterable $conditions,
    ) {
    }

    public function matches(Throwable $exception): bool
    {
        foreach ($this->conditions as $condition) {
            if (!$condition->matches($exception)) {
                return false;
            }
        }

        return true;
    }
}
