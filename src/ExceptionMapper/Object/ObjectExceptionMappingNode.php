<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object;

use PhPhD\ExceptionMapper\ExceptionMappingNode;
use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionReciprocal;
use PhPhD\ExceptionMapper\Object\Property\Path\PropertyPath;

use function spl_object_id;

/** @internal */
final class ObjectExceptionMappingNode implements ExceptionMappingNode
{
    private const INT_ID_BITMASK = 8 * PHP_INT_SIZE - 1; // = 0b111111

    private const NO_MATCH = 0b0;

    private ?int $objectTraceBitmask = null;

    private ?self $embracingObjectNode = null;

    public function __construct(
        private readonly object $object,
        private readonly ?ExceptionMappingNode $embracingNode,
        /** @var iterable<ExceptionMatcher> */
        private readonly iterable $catchProperties,
        /** @var iterable<ExceptionMatcher> */
        private readonly iterable $cascadeProperties,
    ) {
    }

    /** Own #[Catch_] properties precede over the nested ones */
    public function match(ExceptionReciprocal $reciprocal): bool
    {
        foreach ($this->catchProperties as $property) {
            if ($property->match($reciprocal)) {
                return true;
            }
        }

        foreach ($this->cascadeProperties as $property) {
            if ($property->match($reciprocal)) {
                return true;
            }
        }

        return false;
    }

    /** @return iterable<ExceptionMappingNode> */
    public function getTrace(): iterable
    {
        yield $this;

        if (null !== $this->embracingNode) {
            yield from $this->embracingNode->getTrace();
        }
    }

    public function getRootObject(): object
    {
        return $this->embracingObjectNode()?->getRootObject() ?? $this->object;
    }

    public function stemsFrom(object $object): bool
    {
        if ($object === $this->object) {
            return true;
        }

        if (self::NO_MATCH === ($this->objectTraceBitmask() & self::objectTraceBit($object))) {
            return false;
        }

        return $this->embracingObjectNode()?->stemsFrom($object) ?? false;
    }

    /** Bloom bitmask filter over embracing nodes' objects */
    private function objectTraceBitmask(): int
    {
        return $this->objectTraceBitmask
            ??= ($this->embracingObjectNode()?->objectTraceBitmask() ?? 0b0) | self::objectTraceBit($this->object);
    }

    /** Bloom filter hash function */
    private static function objectTraceBit(object $object): int
    {
        return 0b1 << (spl_object_id($object) & self::INT_ID_BITMASK);
    }

    public function getLeafObject(): object
    {
        return $this->object;
    }

    public function getPropertyPath(): PropertyPath
    {
        return $this->embracingNode?->getPropertyPath()
            ?? PropertyPath::empty();
    }

    public function getValue(): object
    {
        return $this->object;
    }

    private function embracingObjectNode(): ?self
    {
        return $this->embracingObjectNode ??= $this->findEmbracingObjectNode();
    }

    private function findEmbracingObjectNode(): ?self
    {
        if (null === $this->embracingNode) {
            return null;
        }

        foreach ($this->embracingNode->getTrace() as $node) {
            if ($node instanceof self) {
                return $node;
            }
        }

        return null;
    }
}
