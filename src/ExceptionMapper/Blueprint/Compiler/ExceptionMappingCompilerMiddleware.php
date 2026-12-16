<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;

/**
 * Wraps every child compiler (with its decorators) of a graph that {@see ExceptionMappingCompiler::enwrap()} rebuilds.
 *
 * @internal
 */
interface ExceptionMappingCompilerMiddleware
{
    /**
     * @template TReflector of Reflector
     * @template TPrint of ExceptionMatcherBlueprint
     *
     * @param ExceptionMappingCompiler<TReflector,TPrint> $compiler
     *
     * @return ExceptionMappingCompiler<TReflector,TPrint>
     */
    public function wrap(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler;
}
