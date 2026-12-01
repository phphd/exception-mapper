<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint;

use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Blueprint\Matcher\LateBindingExceptionMatcherIteratorAggregate;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\ObjectExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\CascadePropertyExceptionMatcherBlueprint;
use Webmozart\Assert\Assert;

/**
 * @internal
 *
 * @template T of object
 *
 * @implements ExceptionMatcherBlueprint<ExceptionMatcherNode,ObjectExceptionMatcherNode>
 */
final class ObjectExceptionMatcherBlueprint implements ExceptionMatcherBlueprint
{
    public function __construct(
        /** @var class-string<T> */
        public readonly string $className,
        /** @var iterable<PropertyExceptionMatcherBlueprint> */
        public readonly iterable $catchPropertyPrints,
        /** @var iterable<CascadePropertyExceptionMatcherBlueprint> */
        public readonly iterable $cascadePropertyPrints,
    ) {
    }

    /** @param ?T $object */
    public function bind(?ExceptionMatcherNode $embracingNode = null, ?object $object = null): ObjectExceptionMatcherNode
    {
        Assert::notNull($object);
        Assert::isInstanceOf($object, $this->className); // @phpstan-ignore staticMethod.alreadyNarrowedType

        $objectNode = new ObjectExceptionMatcherNode(
            $object,
            $embracingNode,
            $catchProperties = new LateBindingExceptionMatcherIteratorAggregate($this->catchPropertyPrints),
            $cascadeProperties = new LateBindingExceptionMatcherIteratorAggregate($this->cascadePropertyPrints),
        );

        $catchProperties->attachNode($objectNode);
        $cascadeProperties->attachNode($objectNode);

        return $objectNode;
    }
}
