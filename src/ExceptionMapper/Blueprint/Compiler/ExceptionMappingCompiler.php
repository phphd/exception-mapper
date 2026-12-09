<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDerivator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionMappingPrintCompilationFailedException;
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
 *
 * @method ExceptionMappingPrintCompilationFailedException wrapException(Throwable $exception, TReflector $reflector)
 */
interface ExceptionMappingCompiler
{
    /**
     * @internal
     *
     * @param ExceptionMappingCompilerDerivator<contravariant ExceptionMappingCompiler<TReflector,TPrint>> $derivator
     *
     * @return self<TReflector,TPrint>
     */
    public function derivativeOf(ExceptionMappingCompilerDerivator $derivator): self;

    /**
     * @param TReflector $reflector
     *
     * @return null|TPrint
     */
    public function compile(Reflector $reflector): ?ExceptionMatcherBlueprint;
}
