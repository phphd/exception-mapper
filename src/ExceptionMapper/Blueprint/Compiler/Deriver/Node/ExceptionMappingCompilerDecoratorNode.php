<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecoratorPrototype;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\Visitor\ExceptionMappingCompilerNodeDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use SplStack;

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
        /** @var SplStack<ExceptionMappingCompilerDecoratorPrototype> */
        public readonly SplStack $decoratorStack,
        /** @var TCompiler */
        public readonly ExceptionMappingCompiler $innerCompiler,
    ) {
    }

    /** @return TCompiler */
    public function decorate(): ExceptionMappingCompiler
    {
        return $this->decoratorStack->top()->decorate($this->innerCompiler);
    }

    public function deriveWith(ExceptionMappingCompilerNodeDeriver $visitor): ExceptionMappingCompiler
    {
        return $visitor->visitDecorator($this);
    }
}
