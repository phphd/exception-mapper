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
        public readonly ?ExceptionMappingCompiler $outerCompiler,
        /** @var ?ExceptionMappingCompiler */
        public readonly ?ExceptionMappingCompiler $pivotCompiler,
    ) {
        $this->compiler = $outerCompiler ?? $pivotCompiler ?? throw new LogicException('Compiler must be provided.');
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
    public static function pivot(ExceptionMappingCompiler $compiler): self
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
     * @param Closure(self): TCompiler $pivotVisitor
     *
     * @return ExceptionMappingCompiler
     */
    public function accept(Closure $referenceVisitor, Closure $decoratorVisitor, Closure $pivotVisitor): ExceptionMappingCompiler
    {
        return match (true) {
            $this->isReference() => $referenceVisitor($this),
            $this->isDecorator() => $decoratorVisitor($this),
            $this->isPivot() => $pivotVisitor($this),
        };
    }

    public function isDecorator(): bool
    {
        return null !== $this->outerCompiler && null !== $this->pivotCompiler;
    }

    public function isPivot(): bool
    {
        return null === $this->outerCompiler && null !== $this->pivotCompiler;
    }

    public function isReference(): bool
    {
        return null !== $this->outerCompiler && null === $this->pivotCompiler;
    }
}
