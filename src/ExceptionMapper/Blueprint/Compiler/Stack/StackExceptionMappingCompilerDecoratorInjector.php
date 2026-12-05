<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Stack;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerWalker;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;

/**
 * @deprecated
 * Applies the middleware to the compiler one after another, in the listed order:
 * every next middleware wraps the compiler that the previous one returned.
 *
 * @internal
 */
final class StackExceptionMappingCompilerDecoratorInjector implements ExceptionMappingCompilerWalker
{
    /** @api */
    public function __construct(
        /** @var list<ExceptionMappingCompilerWalker> */
        private readonly array $middlewares,
    ) {
    }

    /**
     * @template TReflector of Reflector
     * @template TPrint of ExceptionMatcherBlueprint
     *
     * @param ExceptionMappingCompiler<TReflector,TPrint> $compiler
     *
     * @return ExceptionMappingCompiler<TReflector,TPrint>
     */
    public function transform(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        foreach ($this->middlewares as $middleware) {
            $compiler = $middleware->transform($compiler);
        }

        return $compiler;
    }
}
