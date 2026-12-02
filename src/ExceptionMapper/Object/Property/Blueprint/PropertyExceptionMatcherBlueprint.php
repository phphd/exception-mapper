<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Blueprint;

use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Blueprint\Matcher\DeferredExceptionMatcherIterator;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\ObjectExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\PropertyExceptionMatcherNode;
use ReflectionProperty;
use Throwable;

/**
 * @internal
 *
 * @implements ExceptionMatcherBlueprint<ObjectExceptionMatcherNode,PropertyExceptionMatcherNode>
 */
final class PropertyExceptionMatcherBlueprint implements ExceptionMatcherBlueprint
{
    public function __construct(
        public readonly ReflectionProperty $property,
        /** @var iterable<CatchExceptionMatcherBlueprint<Throwable>> */
        public readonly iterable $catchPrints,
    ) {
    }

    /** @param ObjectExceptionMatcherNode $embracingNode */
    public function instantiateFor(ExceptionMatcherNode $embracingNode): PropertyExceptionMatcherNode
    {
        $propertyNode = new PropertyExceptionMatcherNode(
            $embracingNode,
            $this->property->getName(),
            $this->getPropertyValue($embracingNode->getLeafObject()),
            $catchMatchers = new DeferredExceptionMatcherIterator($this->catchPrints),
        );

        $catchMatchers->bindNode($propertyNode);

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
