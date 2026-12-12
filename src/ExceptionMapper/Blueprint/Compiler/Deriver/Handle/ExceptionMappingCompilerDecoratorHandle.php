<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecoratorPrototype;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\Deriver\ExceptionMappingCompilerHandleDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use SplStack;

/**
 * @internal
 *
 * @template-covariant TCompiler of ExceptionMappingCompiler
 *
 * @implements ExceptionMappingCompilerHandle<TCompiler>
 */
final class ExceptionMappingCompilerDecoratorHandle implements ExceptionMappingCompilerHandle
{
    public function __construct(
        /** @var SplStack<ExceptionMappingCompilerDecoratorPrototype> */
        public readonly SplStack $stack,
        /** @var TCompiler */
        public readonly ExceptionMappingCompiler $innerCompiler,
    ) {
    }

    /** @return TCompiler */
    public function apply(): ExceptionMappingCompiler
    {
        return $this->stack->top()->decorate($this->innerCompiler);
    }

    /** @return TCompiler */
    public function omit(): ExceptionMappingCompiler
    {
        return $this->innerCompiler;
    }

    /**
     * @template TInnerCompiler of ExceptionMappingCompiler
     *
     * @param TInnerCompiler $compiler
     *
     * @return self<TInnerCompiler>
     */
    public function __invoke(ExceptionMappingCompiler $compiler): self
    {
        return new self(clone $this->stack, $compiler);
    }

    /** @internal */
    public function deriveCompilerWith(ExceptionMappingCompilerHandleDeriver $deriver): ExceptionMappingCompiler
    {
        return $deriver->decorator($this);
    }
}
