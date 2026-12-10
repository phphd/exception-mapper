<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\Deriver\ExceptionMappingCompilerHandleDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/**
 * Compiler of another hierarchy that target refers to.
 *
 * @internal
 *
 * @template-covariant TCompiler of ExceptionMappingCompiler
 *
 * @implements ExceptionMappingCompilerHandle<TCompiler>
 */
final class ExceptionMappingCompilerReferenceHandle implements ExceptionMappingCompilerHandle
{
    public function __construct(
        /** @var TCompiler */
        public readonly ExceptionMappingCompiler $referencedCompiler,
    ) {
    }

    /** @internal */
    public function deriveCompilerWith(ExceptionMappingCompilerHandleDeriver $deriver): ExceptionMappingCompiler
    {
        return $deriver->reference($this);
    }
}
