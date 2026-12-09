<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\Visitor\ExceptionMappingCompilerNodeVisitor;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/**
 * A compiler that {@see ExceptionMappingCompilerDeriver} visits,
 * together with the compiler it decorates (if any).
 *
 * @internal
 *
 * @template-covariant TCompiler of ExceptionMappingCompiler
 */
interface ExceptionMappingCompilerNode
{
    /**
     * @template TResultCompiler of ExceptionMappingCompiler
     *
     * @param ExceptionMappingCompilerNodeVisitor<TCompiler,TResultCompiler> $visitor
     *
     * @return TResultCompiler
     */
    public function accept(ExceptionMappingCompilerNodeVisitor $visitor): ExceptionMappingCompiler;
}
