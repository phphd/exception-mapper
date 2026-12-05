<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\Exception;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionMappingPrintCompilationFailedException;
use ReflectionClass;
use Throwable;

/** @internal */
final class ObjectExceptionMappingPrintCompilationFailedException extends ExceptionMappingPrintCompilationFailedException
{
    public function __construct(
        /** @var ReflectionClass<object> */
        private readonly ReflectionClass $class,
        Throwable $previous,
    ) {
        parent::__construct(
            'Class exception mapping compilation has failed.',
            previous: $previous,
        );
    }

    /** @return class-string */
    public function getClassName(): string
    {
        return $this->class->getName();
    }

    public function getPropertyName(): ?string
    {
        return null;
    }
}
