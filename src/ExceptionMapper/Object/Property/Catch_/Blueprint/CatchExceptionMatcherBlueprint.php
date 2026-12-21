<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint;

use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_\CatchExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\MatchConditionBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormat;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatServices;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\PropertyExceptionMatcherNode;
use Throwable;

/**
 * @internal
 *
 * @template TException of Throwable
 * @template TResult = mixed
 *
 * @implements ExceptionMatcherBlueprint<PropertyExceptionMatcherNode,CatchExceptionMatcherNode<TException,TResult>>
 */
final class CatchExceptionMatcherBlueprint implements ExceptionMatcherBlueprint
{
    public function __construct(
        /** @var MatchConditionBlueprint<TException> */
        public readonly MatchConditionBlueprint $conditionPrint,
        /** @var ?ExceptionMatchFormatter<TException,TResult|ExceptionMatchFormat<TResult,covariant ExceptionMatchFormatServices>> */
        public readonly ?ExceptionMatchFormatter $formatter,
    ) {
    }

    /**
     * @param PropertyExceptionMatcherNode $embracingNode
     *
     * @return CatchExceptionMatcherNode<TException,TResult>
     */
    public function instantiateFor(ExceptionMatcherNode $embracingNode): CatchExceptionMatcherNode
    {
        return new CatchExceptionMatcherNode(
            $embracingNode,
            $this->conditionPrint->instantiateFor($embracingNode),
            $this->formatter,
        );
    }
}
