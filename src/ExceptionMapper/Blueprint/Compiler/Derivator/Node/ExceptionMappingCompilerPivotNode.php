<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\Visitor\ExceptionMappingCompilerNodeVisitor;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/**
 * The underlying compiler
 *
 * @internal
 *
 * @template-covariant TCompiler of ExceptionMappingCompiler
 *
 * @implements ExceptionMappingCompilerNode<TCompiler>
 */
final class ExceptionMappingCompilerPivotNode implements ExceptionMappingCompilerNode
{
    public function __construct(
        /** @var TCompiler */
        public readonly ExceptionMappingCompiler $compiler,
    ) {
    }

    /** @inheritDoc */
    public function accept(ExceptionMappingCompilerNodeVisitor $visitor): ExceptionMappingCompiler
    {
        return $visitor->visitPivot($this);
    }
}
