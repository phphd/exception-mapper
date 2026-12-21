<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_;

use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\MatchCondition;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionReciprocal;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormat;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatServices;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Path\PropertyPath;
use Throwable;

/**
 * @internal
 *
 * @template TException of Throwable
 * @template TResult = mixed
 *
 * @implements MatchCondition<TException>
 * @implements ExceptionMatchFormatter<TException,null|TResult|ExceptionMatchFormat<TResult,covariant ExceptionMatchFormatServices>>
 */
final class CatchExceptionMatcherNode implements ExceptionMatcherNode, MatchCondition, ExceptionMatchFormatter
{
    public function __construct(
        private readonly ExceptionMatcherNode $property,
        /** @var MatchCondition<TException> */
        private readonly MatchCondition $condition,
        /** @var ?ExceptionMatchFormatter<TException,TResult|ExceptionMatchFormat<TResult,covariant ExceptionMatchFormatServices>> */
        private readonly ?ExceptionMatchFormatter $formatter,
    ) {
    }

    public function match(ExceptionReciprocal $reciprocal): bool
    {
        return $reciprocal->match($this);
    }

    public function format(ExceptionMatch $exceptionMatch): mixed
    {
        return $this->formatter?->format($exceptionMatch);
    }

    /** @return iterable<ExceptionMatcherNode> */
    public function getTrace(): iterable
    {
        yield $this;

        yield from $this->property->getTrace();
    }

    public function getRootObject(): object
    {
        return $this->property->getRootObject();
    }

    public function stemsFrom(object $object): bool
    {
        return $this->property->stemsFrom($object);
    }

    public function getLeafObject(): object
    {
        return $this->property->getLeafObject();
    }

    public function getPropertyPath(): PropertyPath
    {
        return $this->property->getPropertyPath();
    }

    public function getValue(): mixed
    {
        return $this->property->getValue();
    }

    /** @param TException $exception */
    public function matches(Throwable $exception): bool
    {
        return $this->condition->matches($exception);
    }
}
