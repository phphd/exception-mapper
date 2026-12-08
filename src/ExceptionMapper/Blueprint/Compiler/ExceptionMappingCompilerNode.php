<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use LogicException;

/**
 * A compiler that {@see ExceptionMappingCompilerTransformer} visits,
 * together with the compiler it decorates (if any).
 *
 * @internal
 *
 * @template-covariant TCompiler of ExceptionMappingCompiler
 */
final class ExceptionMappingCompilerNode
{
    /** @var TCompiler */
    private readonly ExceptionMappingCompiler $compiler;

    private function __construct(
        /** @var ?TCompiler */
        private readonly ?ExceptionMappingCompiler $outerCompiler,
        /** @var ?TCompiler */
        private readonly ?ExceptionMappingCompiler $innerCompiler,
    ) {
        $this->compiler = $outerCompiler ?? $innerCompiler ?? throw new LogicException('Compiler must be provided.');
    }

    /**
     * @template TDecoratorCompiler of ExceptionMappingCompiler
     *
     * @param TDecoratorCompiler $decorator
     * @param TDecoratorCompiler $innerCompiler
     *
     * @return self<TDecoratorCompiler>
     */
    public static function decorator(ExceptionMappingCompiler $decorator, ExceptionMappingCompiler $innerCompiler): self
    {
        return new self($decorator, $innerCompiler);
    }

    /**
     * @template TCoreCompiler of ExceptionMappingCompiler
     *
     * @param TCoreCompiler $compiler
     *
     * @return self<TCoreCompiler>
     */
    public static function core(ExceptionMappingCompiler $compiler): self
    {
        return new self(null, $compiler);
    }

    /**
     * @template TReferenceCompiler of ExceptionMappingCompiler
     *
     * @param TReferenceCompiler $compiler
     *
     * @return self<TReferenceCompiler>
     */
    public static function reference(ExceptionMappingCompiler $compiler): self
    {
        return new self($compiler, null);
    }

    /** @return TCompiler */
    public function getCompiler(): ExceptionMappingCompiler
    {
        return $this->compiler;
    }

    public function isDecorator(): bool
    {
        return null !== $this->outerCompiler && null !== $this->innerCompiler;
    }

    public function isCore(): bool
    {
        return null === $this->outerCompiler && null !== $this->innerCompiler;
    }

    public function isReference(): bool
    {
        return null !== $this->outerCompiler && null === $this->innerCompiler;
    }
}
