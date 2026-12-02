<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint;

use ArrayIterator;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;
use PhPhD\ExceptionMapper\Object\ObjectExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\PropertyExceptionMatcherNode;
use ReflectionProperty;

/**
 * @internal
 *
 * @implements ExceptionMatcherBlueprint<ObjectExceptionMatcherNode,PropertyExceptionMatcherNode>
 */
final class CascadePropertyExceptionMatcherBlueprint implements ExceptionMatcherBlueprint
{
    public function __construct(
        public readonly ReflectionProperty $property,
        /** @var ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcher> */
        private readonly ExceptionMatcherBlueprint $cascadeMatcherPrint,
    ) {
    }

    /** @param ObjectExceptionMatcherNode $embracingNode */
    public function instantiateFor(ExceptionMatcherNode $embracingNode): ?PropertyExceptionMatcherNode
    {
        if (!$this->property->isInitialized($object = $embracingNode->getLeafObject())) {
            return null;
        }

        /** @var ArrayIterator<int,ExceptionMatcher> $matchers */
        $matchers = new ArrayIterator();

        $propertyNode = new PropertyExceptionMatcherNode(
            $embracingNode,
            $this->property->getName(),
            $this->property->getValue($object),
            $matchers,
        );

        if (null === $cascadeMatcher = $this->cascadeMatcherPrint->instantiateFor($propertyNode)) {
            return null;
        }

        $matchers->append($cascadeMatcher);

        return $propertyNode;
    }
}
