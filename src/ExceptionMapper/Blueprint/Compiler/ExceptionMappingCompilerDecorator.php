<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;
use Throwable;

/**
 * @internal
 *
 * @template TReflector of Reflector
 * @template TPrint of ExceptionMatcherBlueprint
 *
 * @extends ExceptionMappingCompiler<TReflector,TPrint>
 */
interface ExceptionMappingCompilerDecorator extends ExceptionMappingCompiler
{
    /**
     * Rebuilds the compiler with decorated compilers wrapped by the middleware.
     *
     * @return self<TReflector,TPrint>
     */
    public function with(ExceptionMappingCompilerMiddleware $middleware): self;

    /**
     * @param TReflector $reflector
     *
     * @return null|TPrint
     */
    public function compile(Reflector $reflector, mixed ...$context): ?ExceptionMatcherBlueprint;

    /** @param TReflector $reflector */
    public function compilationFailedException(Throwable $cause, Reflector $reflector, mixed ...$context): ExceptionMappingPrintCompilationFailedException;
}
