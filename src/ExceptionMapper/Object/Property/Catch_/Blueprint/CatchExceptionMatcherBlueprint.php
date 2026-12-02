<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint;

use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_\CatchExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\MatchConditionBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\PropertyExceptionMatcherNode;
use Throwable;

/**
 * @internal
 *
 * @template TException of Throwable
 *
 * @implements ExceptionMatcherBlueprint<PropertyExceptionMatcherNode,CatchExceptionMatcherNode<TException>>
 */
final class CatchExceptionMatcherBlueprint implements ExceptionMatcherBlueprint
{
    public function __construct(
        /** @var MatchConditionBlueprint<TException> */
        private readonly MatchConditionBlueprint $conditionPrint,
        /** @var ?class-string<ExceptionMatchFormatter<TException,mixed>> */
        private readonly ?string $formatterId,
        private readonly ?string $messageTemplate,
    ) {
    }

    /**
     * @param PropertyExceptionMatcherNode $embracingNode
     *
     * @return CatchExceptionMatcherNode<TException>
     */
    public function instantiateFor(ExceptionMatcherNode $embracingNode): CatchExceptionMatcherNode
    {
        return new CatchExceptionMatcherNode(
            $embracingNode,
            $this->conditionPrint->instantiateFor($embracingNode),
            $this->formatterId,
            $this->messageTemplate,
        );
    }

    /** @return MatchConditionBlueprint<TException> */
    public function getConditionPrint(): MatchConditionBlueprint
    {
        return $this->conditionPrint;
    }
}
