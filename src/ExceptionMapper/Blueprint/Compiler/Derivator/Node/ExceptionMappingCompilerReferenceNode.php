<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDerivator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\Visitor\ExceptionMappingCompilerNodeVisitor;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/**
 * A compiler that is not derived yet: a pivot compiler refers to it.
 *
 * @internal
 *
 * @template-covariant TCompiler of ExceptionMappingCompiler
 *
 * @implements ExceptionMappingCompilerNode<TCompiler>
 */
final class ExceptionMappingCompilerReferenceNode implements ExceptionMappingCompilerNode
{
    public function __construct(
        /** @var TCompiler */
        public readonly ExceptionMappingCompiler $compiler,
    ) {
    }

    /** @inheritDoc */
    public function accept(ExceptionMappingCompilerNodeVisitor $visitor): ExceptionMappingCompiler
    {
        return $visitor->visitReference($this);
    }

    /**
     * Follows the reference down: derives the referenced compiler with the given derivator.
     */
    public function derivativeOf(ExceptionMappingCompilerDerivator $derivator): ExceptionMappingCompiler
    {
        return $this->compiler->derivativeOf($derivator);
    }
}
