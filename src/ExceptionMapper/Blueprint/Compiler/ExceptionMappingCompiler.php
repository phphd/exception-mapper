<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;
use Throwable;

/**
 * Compiles the mapping declared on a single reflection element into an exception-matching print.
 *
 * @internal
 *
 * @template TReflector of Reflector
 *
 * @template TPrint of ExceptionMatcherBlueprint
 */
interface ExceptionMappingCompiler
{
    /**
     * Rebuilds the compiler with its child compilers enwrapped by the middleware.
     *
     * @return self<TReflector,TPrint>
     */
    public function enwrap(ExceptionMappingCompilerMiddleware $middleware): self;

    /**
     * @param TReflector $reflector
     *
     * @return null|TPrint
     */
    public function compile(Reflector $reflector): ?ExceptionMatcherBlueprint;

    /** @param TReflector $reflector */
    public function compilationFailedException(Throwable $cause, Reflector $reflector): ExceptionMappingPrintCompilationFailedException;
}
