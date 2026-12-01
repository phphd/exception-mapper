<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Blueprint;

use PhPhD\ExceptionMapper\Blueprint\ExceptionMappingBlueprint;
use PhPhD\ExceptionMapper\Blueprint\Matcher\LateBindingExceptionMatcherIteratorAggregate;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\ObjectExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMappingBlueprint;
use PhPhD\ExceptionMapper\Object\Property\PropertyExceptionMatcherNode;
use ReflectionProperty;
use Throwable;

/**
 * @internal
 *
 * @implements ExceptionMappingBlueprint<ObjectExceptionMatcherNode,PropertyExceptionMatcherNode>
 */
final class PropertyExceptionMappingBlueprint implements ExceptionMappingBlueprint
{
    public function __construct(
        public readonly ReflectionProperty $property,
        /** @var iterable<CatchExceptionMappingBlueprint<Throwable>> */
        public readonly iterable $catchPrints,
    ) {
    }

    /** @param ObjectExceptionMatcherNode $embracingNode */
    public function bind(ExceptionMatcherNode $embracingNode): PropertyExceptionMatcherNode
    {
        $propertyNode = new PropertyExceptionMatcherNode(
            $embracingNode,
            $this->property->getName(),
            $this->getPropertyValue($embracingNode->getLeafObject()),
            $matchersIterable = new LateBindingExceptionMatcherIteratorAggregate($this->catchPrints),
        );

        $matchersIterable->attachNode($propertyNode);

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
