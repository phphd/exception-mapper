<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint;

use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\MatchCondition;
use Throwable;

/**
 * @api
 *
 * @template TException of Throwable
 */
interface MatchConditionBlueprint
{
    /** @return MatchCondition<TException> */
    public function instantiateFor(ExceptionMatcherNode $node): MatchCondition;
}
