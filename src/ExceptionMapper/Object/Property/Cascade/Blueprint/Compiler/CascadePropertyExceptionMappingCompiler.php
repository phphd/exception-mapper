<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\Compiler;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerMiddleware;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMappingBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Exception\PropertyExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\CascadePropertyExceptionMappingBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\Compiler\Type\PossiblyExceptionMappedType;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Blueprint\CascadeValueExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Type\PropertyType;
use ReflectionProperty;
use Reflector;
use Throwable;

/**
 * @internal
 *
 * @implements ExceptionMappingCompiler<ReflectionProperty,CascadePropertyExceptionMappingBlueprint>
 */
final class CascadePropertyExceptionMappingCompiler implements ExceptionMappingCompiler
{
    /** @api */
    public function __construct(
        private readonly CascadeValueExceptionMatcherBlueprint $cascadeValuePrint,
    ) {
    }

    public function enwrap(ExceptionMappingCompilerMiddleware $middleware): ExceptionMappingCompiler
    {
        return $middleware->wrap($this);
    }

    /** @param ReflectionProperty $reflector */
    public function compile(Reflector $reflector): ?CascadePropertyExceptionMappingBlueprint
    {
        try {
            return $this->doCompile($reflector);
        } catch (Throwable $e) {
            throw new PropertyExceptionMappingPrintCompilationFailedException($reflector, $e);
        }
    }

    /** @param CascadePropertyExceptionMappingBlueprint $blueprint */
    public function forceFullCompilation(ExceptionMappingBlueprint $blueprint): void
    {
        // Nested classes are compiled on their own, so nothing to force.
    }

    private function doCompile(ReflectionProperty $property): ?CascadePropertyExceptionMappingBlueprint
    {
        if (!$this->propertyType($property)->takes(self::possiblyExceptionMappedType())) {
            return null;
        }

        return new CascadePropertyExceptionMappingBlueprint($property, $this->cascadeValuePrint);
    }

    private function propertyType(ReflectionProperty $property): PropertyType
    {
        return new PropertyType($property->getType());
    }

    private static function possiblyExceptionMappedType(): PossiblyExceptionMappedType
    {
        static $possiblyExceptionMappedType = new PossiblyExceptionMappedType();

        /** @phpstan-var PossiblyExceptionMappedType */
        return $possiblyExceptionMappedType;
    }
}
