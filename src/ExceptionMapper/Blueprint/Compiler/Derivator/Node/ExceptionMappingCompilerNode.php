<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node;

use Closure;
use LogicException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDerivator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use Webmozart\Assert\Assert;

/**
 * A compiler that {@see ExceptionMappingCompilerDerivator} visits,
 * together with the compiler it decorates (if any).
 *
 * @internal
 *
 * @template-covariant TCompiler of ExceptionMappingCompiler
 */
final class ExceptionMappingCompilerNode
{
    /** @var ExceptionMappingCompiler */
    private readonly ExceptionMappingCompiler $compiler;

    private function __construct(
        /** @var ?ExceptionMappingCompiler */
        private readonly ?ExceptionMappingCompiler $outerCompiler,
        /** @var ?ExceptionMappingCompiler */
        private readonly ?ExceptionMappingCompiler $innerCompiler,
    ) {
        $this->compiler = $outerCompiler ?? $innerCompiler ?? throw new LogicException('Compiler must be provided.');
    }

    /**
     * @template TDecoratorCompiler of ExceptionMappingCompiler
     *
     * @param ExceptionMappingCompiler $decorator
     * @param ExceptionMappingCompiler $innerCompiler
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
     * @param ExceptionMappingCompiler $compiler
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
     * @param ExceptionMappingCompiler $compiler
     *
     * @return self<TReferenceCompiler>
     */
    public static function reference(ExceptionMappingCompiler $compiler): self
    {
        return new self($compiler, null);
    }

    /** @return ExceptionMappingCompiler */
    public function getCompiler(): ExceptionMappingCompiler
    {
        return $this->compiler;
    }

    /**
     * Follows the reference down: derives the referenced compiler with the given derivator.
     *
     * @return ExceptionMappingCompiler
     */
    public function cascade(ExceptionMappingCompilerDerivator $derivator): ExceptionMappingCompiler
    {
        Assert::true($this->isReference());

        return $this->compiler->derivativeOf($derivator);
    }

    /**
     * @param Closure(self): TCompiler $referenceVisitor
     * @param Closure(self): TCompiler $decoratorVisitor
     * @param Closure(self): TCompiler $coreVisitor
     *
     * @return ExceptionMappingCompiler
     */
    public function accept(Closure $referenceVisitor, Closure $decoratorVisitor, Closure $coreVisitor): ExceptionMappingCompiler
    {
        return match (true) {
            $this->isReference() => $referenceVisitor($this),
            $this->isDecorator() => $decoratorVisitor($this),
            $this->isCore() => $coreVisitor($this),
        };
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
