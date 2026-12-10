<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\Deriver;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerDecoratorHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerReferenceHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingTargetCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/**
 * @internal
 *
 * @template-contravariant TCompiler of ExceptionMappingCompiler
 * @template-covariant TResultCompiler of ExceptionMappingCompiler
 */
interface ExceptionMappingCompilerHandleDeriver
{
    /**
     * @param ExceptionMappingCompilerReferenceHandle<TCompiler> $reference
     *
     * @return TResultCompiler
     */
    public function reference(ExceptionMappingCompilerReferenceHandle $reference): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerDecoratorHandle<TCompiler> $decorator
     *
     * @return TResultCompiler
     */
    public function decorator(ExceptionMappingCompilerDecoratorHandle $decorator): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingTargetCompilerHandle<TCompiler> $target
     *
     * @return TResultCompiler
     */
    public function target(ExceptionMappingTargetCompilerHandle $target): ExceptionMappingCompiler;
}
