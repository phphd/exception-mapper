<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerMiddleware;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use ReflectionClass;
use Reflector;
use Throwable;

use function is_array;
use function iterator_to_array;

/**
 * @internal
 *
 * @implements EagerExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>
 */
final class ObjectEagerExceptionMappingCompiler implements EagerExceptionMappingCompiler
{
    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>> */
        private readonly ExceptionMappingCompiler $compiler,
    ) {
    }

    public function with(ExceptionMappingCompilerMiddleware $middleware): self
    {
        return new self($middleware->wrap($this->compiler));
    }

    /** @param ReflectionClass<object> $reflector */
    public function compile(Reflector $reflector, mixed ...$context): ?ObjectExceptionMatcherBlueprint
    {
        if (null === $objectPrint = $this->compiler->compile($reflector, ...$context)) {
            return null;
        }

        return $this->precompile($objectPrint);
    }

    /**
     * @param ObjectExceptionMatcherBlueprint<object> $print
     *
     * @return ObjectExceptionMatcherBlueprint<object>
     */
    public function precompile(ExceptionMatcherBlueprint $print): ObjectExceptionMatcherBlueprint
    {
        if (!is_array($print->catchPropertyPrints)) {
            $catchPropertyPrints = iterator_to_array($print->catchPropertyPrints, preserve_keys: false);
        }

        if (!is_array($print->cascadePropertyPrints)) {
            $cascadePropertyPrints = iterator_to_array($print->cascadePropertyPrints, preserve_keys: false);
        }

        if (!isset($catchPropertyPrints) && !isset($cascadePropertyPrints)) {
            return $print;
        }

        return new ObjectExceptionMatcherBlueprint(
            $print->className,
            $catchPropertyPrints ?? $print->catchPropertyPrints,
            $cascadePropertyPrints ?? $print->cascadePropertyPrints,
        );
    }

    /** @param ReflectionClass<object> $reflector */
    public function compilationFailedException(Throwable $cause, Reflector $reflector, mixed ...$context): ExceptionMappingPrintCompilationFailedException
    {
        return $this->compiler->compilationFailedException($cause, $reflector, ...$context);
    }
}
