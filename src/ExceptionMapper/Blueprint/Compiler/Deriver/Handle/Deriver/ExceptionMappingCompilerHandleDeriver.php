<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\Deriver;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerDecoratorHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerReferenceHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingTargetCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/**
 * @api
 *
 * @template TInCompiler of ExceptionMappingCompiler
 *
 * @template TOutCompiler of TInCompiler = TInCompiler
 */
interface ExceptionMappingCompilerHandleDeriver
{
    /**
     * @param ExceptionMappingCompilerReferenceHandle<covariant TInCompiler> $reference
     *
     * @return TOutCompiler
     */
    public function reference(ExceptionMappingCompilerReferenceHandle $reference): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerDecoratorHandle<covariant TInCompiler> $decorator
     *
     * @return TOutCompiler
     */
    public function decorator(ExceptionMappingCompilerDecoratorHandle $decorator): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingTargetCompilerHandle<covariant TInCompiler> $target
     *
     * @return TOutCompiler
     */
    public function target(ExceptionMappingTargetCompilerHandle $target): ExceptionMappingCompiler;
}
