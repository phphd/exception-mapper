<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\Visitor\ExceptionMappingCompilerNodeVisitor;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/**
 * Compiler of another hierarchy that pivot refers to.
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
        public readonly ExceptionMappingCompiler $referencedCompiler,
    ) {
    }

    public function accept(ExceptionMappingCompilerNodeVisitor $visitor): ExceptionMappingCompiler
    {
        return $visitor->visitReference($this);
    }
}
