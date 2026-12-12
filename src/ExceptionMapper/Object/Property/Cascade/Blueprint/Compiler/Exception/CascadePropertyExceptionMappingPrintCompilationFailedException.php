<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\Compiler\Exception;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionMappingPrintCompilationFailedException;
use ReflectionProperty;
use Throwable;

/**
 * @internal
 *
 * @codeCoverageIgnore - never fails
 */
final class CascadePropertyExceptionMappingPrintCompilationFailedException extends ExceptionMappingPrintCompilationFailedException
{
    public function __construct(
        private readonly ReflectionProperty $property,
        Throwable $previous,
    ) {
        parent::__construct(
            'Cascade property exception mapping compilation failed.',
            previous: $previous,
        );
    }

    /** @return class-string */
    public function getClassName(): string
    {
        return $this->property->getDeclaringClass()
            ->getName()
        ;
    }

    public function getPropertyName(): string
    {
        return $this->property->getName();
    }
}
