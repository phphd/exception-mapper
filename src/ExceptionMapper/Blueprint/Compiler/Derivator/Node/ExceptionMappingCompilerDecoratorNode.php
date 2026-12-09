<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\Visitor\ExceptionMappingCompilerNodeVisitor;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/**
 * A derived decorator, together with the derived compiler it decorates.
 *
 * @internal
 *
 * @template-covariant TCompiler of ExceptionMappingCompiler
 *
 * @implements ExceptionMappingCompilerNode<TCompiler>
 */
final class ExceptionMappingCompilerDecoratorNode implements ExceptionMappingCompilerNode
{
    public function __construct(
        /** @var TCompiler */
        public readonly ExceptionMappingCompiler $compiler,
        /** @var TCompiler */
        public readonly ExceptionMappingCompiler $innerCompiler,
    ) {
    }

    /** @inheritDoc */
    public function accept(ExceptionMappingCompilerNodeVisitor $visitor): ExceptionMappingCompiler
    {
        return $visitor->visitDecorator($this);
    }
}
