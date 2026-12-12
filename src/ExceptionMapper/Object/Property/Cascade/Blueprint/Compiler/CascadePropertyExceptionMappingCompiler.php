<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\Compiler;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerMiddleware;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\CascadePropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\Compiler\Exception\CascadePropertyExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\Compiler\Type\PossiblyExceptionMappedType;
use PhPhD\ExceptionMapper\Object\Property\Type\PropertyType;
use ReflectionProperty;
use Reflector;
use Throwable;

/**
 * @internal
 *
 * @implements ExceptionMappingCompiler<ReflectionProperty,CascadePropertyExceptionMatcherBlueprint>
 */
final class CascadePropertyExceptionMappingCompiler implements ExceptionMappingCompiler
{
    /** @api */
    public function __construct(
        /** @var ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcher> */
        private readonly ExceptionMatcherBlueprint $cascadeMatcherPrint,
    ) {
    }

    public function enwrap(ExceptionMappingCompilerMiddleware $middleware): ExceptionMappingCompiler
    {
        return $this;
    }

    /** @param ReflectionProperty $reflector */
    public function wrapException(Throwable $exception, Reflector $reflector): CascadePropertyExceptionMappingPrintCompilationFailedException
    {
        return new CascadePropertyExceptionMappingPrintCompilationFailedException($reflector, $exception);
    }

    /** @param ReflectionProperty $reflector */
    public function compile(Reflector $reflector): ?CascadePropertyExceptionMatcherBlueprint
    {
        if (!$this->propertyType($reflector)->takes(self::possiblyExceptionMappedType())) {
            return null;
        }

        return new CascadePropertyExceptionMatcherBlueprint($reflector, $this->cascadeMatcherPrint);
    }

    /** @param CascadePropertyExceptionMatcherBlueprint $blueprint */
    public function forceFullCompilation(ExceptionMatcherBlueprint $blueprint): void
    {
        // Nested classes are compiled on their own, so nothing to force.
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
