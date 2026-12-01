<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_;

use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\MatchCondition;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionReciprocal;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Path\PropertyPath;
use Throwable;

/**
 * @internal
 *
 * @template TException of Throwable
 *
 * @implements MatchCondition<TException>
 */
final class CatchExceptionMatcherNode implements ExceptionMatcherNode, MatchCondition
{
    public function __construct(
        private readonly ExceptionMatcherNode $property,
        /** @var MatchCondition<TException> */
        private readonly MatchCondition $condition,
        /** @var ?class-string<ExceptionMatchFormatter<TException,mixed>> */
        private readonly ?string $formatterId,
        private readonly ?string $messageTemplate,
    ) {
    }

    public function match(ExceptionReciprocal $reciprocal): bool
    {
        return $reciprocal->match($this);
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

    /**
     * @internal
     *
     * @return ?class-string<ExceptionMatchFormatter<TException,mixed>>
     */
    public function getFormatterId(): ?string
    {
        return $this->formatterId;
    }

    /** @internal */
    public function getMessageTemplate(): ?string
    {
        return $this->messageTemplate;
    }
}
