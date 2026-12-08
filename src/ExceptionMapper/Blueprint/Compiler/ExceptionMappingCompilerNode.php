<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use LogicException;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;

/**
 * A compiler that {@see ExceptionMappingCompilerTransformer} visits,
 * together with the compiler it decorates (if any).
 *
 * @internal
 *
 * @template TReflector of Reflector
 * @template TPrint of ExceptionMatcherBlueprint
 */
final class ExceptionMappingCompilerNode
{
    /** @var ExceptionMappingCompiler<TReflector,TPrint> */
    private readonly ExceptionMappingCompiler $compiler;

    private function __construct(
        /** @var ?ExceptionMappingCompiler<TReflector,TPrint> */
        private readonly ?ExceptionMappingCompiler $outerCompiler,
        /** @var ?ExceptionMappingCompiler<TReflector,TPrint> */
        private readonly ?ExceptionMappingCompiler $innerCompiler,
    ) {
        $this->compiler = $outerCompiler ?? $innerCompiler ?? throw new LogicException('Compiler must be provided.');
    }

    /**
     * @template TDecoratorReflector of Reflector
     * @template TDecoratorPrint of ExceptionMatcherBlueprint
     *
     * @param ExceptionMappingCompiler<TDecoratorReflector,TDecoratorPrint> $decorator
     * @param ExceptionMappingCompiler<TDecoratorReflector,TDecoratorPrint> $innerCompiler
     *
     * @return self<TDecoratorReflector,TDecoratorPrint>
     */
    public static function decorator(ExceptionMappingCompiler $decorator, ExceptionMappingCompiler $innerCompiler): self
    {
        return new self($decorator, $innerCompiler);
    }

    /**
     * @template TCoreReflector of Reflector
     * @template TCorePrint of ExceptionMatcherBlueprint
     *
     * @param ExceptionMappingCompiler<TCoreReflector,TCorePrint> $compiler
     *
     * @return self<TCoreReflector,TCorePrint>
     */
    public static function core(ExceptionMappingCompiler $compiler): self
    {
        return new self(null, $compiler);
    }

    /**
     * @template TEdgeReflector of Reflector
     * @template TEdgePrint of ExceptionMatcherBlueprint
     *
     * @param ExceptionMappingCompiler<TEdgeReflector,TEdgePrint> $compiler
     *
     * @return self<TEdgeReflector,TEdgePrint>
     */
    public static function reference(ExceptionMappingCompiler $compiler): self
    {
        return new self($compiler, null);
    }

    /** @return ExceptionMappingCompiler<TReflector,TPrint> */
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
