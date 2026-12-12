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
 *
 * @implements MatchConditionBlueprint<TException>
 */
final class PreCompiledMatchConditionBlueprint implements MatchConditionBlueprint
{
    public function __construct(
        /** @var MatchCondition<TException> */
        private readonly MatchCondition $condition,
    ) {
    }

    /**
     * @template TPrintException of Throwable
     *
     * @param MatchConditionBlueprint<TPrintException> $print
     *
     * @phpstan-assert-if-true self<TPrintException> $print
     */
    public static function isPreCompiled(MatchConditionBlueprint $print): bool
    {
        return $print instanceof self;
    }

    /** @return MatchCondition<TException> */
    public function instantiateFor(?ExceptionMatcherNode $node = null): MatchCondition
    {
        return $this->condition;
    }
}
