<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\Visitor\ExceptionMappingCompilerNodeDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/**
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
        public readonly ExceptionMappingCompiler $decorator,
        /** @var TCompiler */
        public readonly ExceptionMappingCompiler $innerCompiler,
    ) {
    }

    public function deriveWith(ExceptionMappingCompilerNodeDeriver $visitor): ExceptionMappingCompiler
    {
        return $visitor->visitDecorator($this);
    }
}
