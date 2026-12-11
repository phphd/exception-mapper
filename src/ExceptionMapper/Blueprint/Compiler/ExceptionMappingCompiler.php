<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;
use Throwable;

/**
 * @internal
 *
 * @template TReflector of Reflector
 *
 * @template TPrint of ExceptionMatcherBlueprint
 */
interface ExceptionMappingCompiler
{
    /**
     * @return self<TReflector,TPrint>
     *
     * @internal
     */
    public function derivedWith(ExceptionMappingCompilerDeriver $deriver): self;

    /** @param TReflector $reflector */
    public function wrapException(Throwable $exception, Reflector $reflector): ExceptionMappingPrintCompilationFailedException;

    /**
     * @param TReflector $reflector
     *
     * @return null|TPrint
     */
    public function compile(Reflector $reflector): ?ExceptionMatcherBlueprint;

    /**
     * @param TPrint $print
     *
     * @return TPrint
     */
    public function materialize(ExceptionMatcherBlueprint $print): ExceptionMatcherBlueprint;
}
