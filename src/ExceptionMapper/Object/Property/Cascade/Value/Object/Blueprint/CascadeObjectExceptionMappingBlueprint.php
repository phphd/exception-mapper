<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Object\Blueprint;

use PhPhD\ExceptionMapper\Blueprint\ExceptionMappingBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\ObjectExceptionMappingBlueprintRegistry;
use PhPhD\ExceptionMapper\Object\ObjectExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Type\Specification\MixedObjectType;

/**
 * @internal
 *
 * @implements ExceptionMappingBlueprint<ExceptionMatcherNode,ObjectExceptionMatcherNode>
 */
final class CascadeObjectExceptionMappingBlueprint implements ExceptionMappingBlueprint
{
    public function __construct(
        /** @var ObjectExceptionMappingBlueprintRegistry<object> */
        private readonly ObjectExceptionMappingBlueprintRegistry $printRegistry,
    ) {
    }

    public function bind(ExceptionMatcherNode $embracingNode): ?ObjectExceptionMatcherNode
    {
        if (!self::isObject()($object = $embracingNode->getValue())) {
            return null;
        }

        if ($embracingNode->stemsFrom($object)) {
            return null;
        }

        $objectPrint = $this->printRegistry->getMappingBlueprint($object::class);

        /** @noinspection PhpNullSafeOperatorCanBeUsedInspection */
        if (null === $objectPrint) {
            return null;
        }

        return $objectPrint->bind($embracingNode, $object);
    }

    public static function isObject(): MixedObjectType
    {
        static $isObject = new MixedObjectType();

        /** @phpstan-var MixedObjectType */
        return $isObject;
    }
}
