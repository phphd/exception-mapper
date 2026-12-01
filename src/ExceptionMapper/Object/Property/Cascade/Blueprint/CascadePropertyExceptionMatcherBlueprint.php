<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint;

use AppendIterator;
use Iterator;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;
use PhPhD\ExceptionMapper\Object\ObjectExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Blueprint\CascadeValueExceptionMatcherBlueprint;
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
        private readonly CascadeValueExceptionMatcherBlueprint $cascadeValuePrint,
    ) {
    }

    /** @param ObjectExceptionMatcherNode $embracingNode */
    public function bind(ExceptionMatcherNode $embracingNode): ?PropertyExceptionMatcherNode
    {
        /** @var AppendIterator<int,ExceptionMatcher,Iterator<int,ExceptionMatcher>> $matchers */
        $matchers = new AppendIterator();

        $propertyNode = new PropertyExceptionMatcherNode(
            $embracingNode,
            $this->property->getName(),
            $this->getPropertyValue($embracingNode->getLeafObject()),
            $matchers,
        );

        if (null === $cascadeMatchers = $this->cascadeValuePrint->bind($propertyNode)) {
            return null;
        }

        $matchers->append($cascadeMatchers);

        return $propertyNode;
    }

    private function getPropertyValue(object $object): mixed
    {
        if (!$this->property->isInitialized($object)) {
            return null;
        }

        return $this->property->getValue($object);
    }
}
