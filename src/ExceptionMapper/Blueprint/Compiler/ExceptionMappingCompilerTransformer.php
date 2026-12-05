<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;

/**
 * Wraps every compiler of a graph that {@see ExceptionMappingCompiler::withTransformation()} rebuilds.
 *
 * @internal
 */
interface ExceptionMappingCompilerTransformer
{
    /**
     * @template TReflector of Reflector
     * @template TPrint of ExceptionMatcherBlueprint
     *
     * @param ExceptionMappingCompiler<TReflector,TPrint> $compiler
     *
     * @return ExceptionMappingCompiler<TReflector,TPrint>
     */
    public function transform(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler;
}
