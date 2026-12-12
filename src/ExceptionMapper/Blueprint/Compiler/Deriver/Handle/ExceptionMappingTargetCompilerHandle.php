<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\Deriver\ExceptionMappingCompilerHandleDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/**
 * @internal
 *
 * @template-covariant TCompiler of ExceptionMappingCompiler
 *
 * @implements ExceptionMappingCompilerHandle<TCompiler>
 */
final class ExceptionMappingTargetCompilerHandle implements ExceptionMappingCompilerHandle
{
    public function __construct(
        /** @var TCompiler */
        public readonly ExceptionMappingCompiler $compiler,
    ) {
    }

    /** @internal */
    public function deriveCompilerWith(ExceptionMappingCompilerHandleDeriver $deriver): ExceptionMappingCompiler
    {
        return $deriver->target($this);
    }
}
