<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Object\Blueprint;

use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\ObjectExceptionMatcherBlueprintRegistry;
use PhPhD\ExceptionMapper\Object\ObjectExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Type\Specification\MixedObjectType;

/**
 * @internal
 *
 * @implements ExceptionMatcherBlueprint<ExceptionMatcherNode,ObjectExceptionMatcherNode>
 */
final class CascadeObjectExceptionMatcherBlueprint implements ExceptionMatcherBlueprint
{
    public function __construct(
        /** @var ObjectExceptionMatcherBlueprintRegistry<object> */
        private readonly ObjectExceptionMatcherBlueprintRegistry $printRegistry,
    ) {
    }

    public function instantiateFor(ExceptionMatcherNode $embracingNode): ?ObjectExceptionMatcherNode
    {
        if (!self::isObject()($object = $embracingNode->getValue())) {
            return null;
        }

        if ($embracingNode->stemsFrom($object)) {
            return null;
        }

        $objectPrint = $this->printRegistry->getMatcherBlueprint($object::class);

        /** @noinspection PhpNullSafeOperatorCanBeUsedInspection */
        if (null === $objectPrint) {
            return null;
        }

        return $objectPrint->instantiateFor($embracingNode, $object);
    }

    public static function isObject(): MixedObjectType
    {
        static $isObject = new MixedObjectType();

        /** @phpstan-var MixedObjectType */
        return $isObject;
    }
}
