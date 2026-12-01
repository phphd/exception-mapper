<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property;

use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionReciprocal;
use PhPhD\ExceptionMapper\Object\Property\Path\PropertyPath;

/** @internal */
final class PropertyExceptionMatcherNode implements ExceptionMatcherNode
{
    public function __construct(
        private readonly ExceptionMatcherNode $objectNode,
        private readonly string $name,
        private readonly mixed $value,
        /** @var iterable<ExceptionMatcher> $matchers */
        private readonly iterable $matchers,
    ) {
    }

    public function match(ExceptionReciprocal $reciprocal): bool
    {
        foreach ($this->matchers as $matcher) {
            if ($matcher->match($reciprocal)) {
                return true;
            }
        }

        return false;
    }

    /** @return iterable<ExceptionMatcherNode> */
    public function getTrace(): iterable
    {
        yield $this;

        yield from $this->objectNode->getTrace();
    }

    public function getRootObject(): object
    {
        return $this->objectNode->getRootObject();
    }

    public function stemsFrom(object $object): bool
    {
        return $this->objectNode->stemsFrom($object);
    }

    public function getLeafObject(): object
    {
        return $this->objectNode->getLeafObject();
    }

    public function getPropertyPath(): PropertyPath
    {
        return $this->objectNode->getPropertyPath()
            ->with($this->name)
        ;
    }

    public function getValue(): mixed
    {
        return $this->value;
    }
}
