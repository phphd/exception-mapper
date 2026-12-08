<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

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
    public function __construct(
        /** @var ExceptionMappingCompiler<TReflector,TPrint> */
        private readonly ExceptionMappingCompiler $outerCompiler,
        /** @var ?ExceptionMappingCompiler<TReflector,TPrint> */
        private readonly ?ExceptionMappingCompiler $innerCompiler = null,
    ) {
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
     * @template TEdgeReflector of Reflector
     * @template TEdgePrint of ExceptionMatcherBlueprint
     *
     * @param ExceptionMappingCompiler<TEdgeReflector,TEdgePrint> $compiler
     *
     * @return self<TEdgeReflector,TEdgePrint>
     */
    public static function edge(ExceptionMappingCompiler $compiler): self
    {
        return new self($compiler, null);
    }

    public function getCompiler(): ExceptionMappingCompiler
    {
        return $this->outerCompiler;
    }

    public function isDecorator(): bool
    {
        return null !== $this->innerCompiler;
    }
}
