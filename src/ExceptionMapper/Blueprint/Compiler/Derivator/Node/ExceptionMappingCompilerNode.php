<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDerivator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\Visitor\ExceptionMappingCompilerNodeVisitor;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/**
 * A compiler that {@see ExceptionMappingCompilerDerivator} visits,
 * together with the compiler it decorates (if any).
 *
 * @internal
 *
 * @template-covariant TCompiler of ExceptionMappingCompiler
 */
interface ExceptionMappingCompilerNode
{
    /**
     * @template TResult of ExceptionMappingCompiler
     *
     * @param ExceptionMappingCompilerNodeVisitor<TCompiler,TResult> $visitor
     *
     * @return TResult
     */
    public function accept(ExceptionMappingCompilerNodeVisitor $visitor): ExceptionMappingCompiler;
}
