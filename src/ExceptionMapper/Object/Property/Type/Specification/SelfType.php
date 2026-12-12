<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Type\Specification;

use ReflectionNamedType;

/** @api */
final class SelfType implements TypeSpecification
{
    private const TYPE_SELF = 'self';

    public function __construct(
        /** @var class-string */
        private readonly string $className,
    ) {
    }

    public function __invoke(mixed $value): bool
    {
        return $value instanceof $this->className;
    }

    public function isSatisfiedBy(ReflectionNamedType $type): bool
    {
        $name = $type->getName();

        if ($name === $this->className) {
            return true;
        }

        // Trait-declared properties keep self unresolved
        return self::TYPE_SELF === $name;
    }
}
