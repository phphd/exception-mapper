<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Delegating;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerMiddleware;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Psr\Container\ContainerInterface;
use Reflector;

/** @internal */
final class DelegatingExceptionMappingCompilerMiddleware implements ExceptionMappingCompilerMiddleware
{
    /**
     * @api
     *
     * @phpstan-ignore missingType.generics
     */
    public function __construct(
        /** @var ContainerInterface<class-string<ExceptionMappingCompiler>,ExceptionMappingCompilerMiddleware> */
        private readonly ContainerInterface $middlewareLocator,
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
    public function wrap(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        return $this->getMiddlewareFor($compiler::class)?->wrap($compiler->with($this)) ?? $compiler->with($this);
    }

    /**
     * @param class-string<ExceptionMappingCompiler> $compilerClass
     *
     * @phpstan-ignore missingType.generics
     */
    private function getMiddlewareFor(string $compilerClass): ?ExceptionMappingCompilerMiddleware
    {
        if (!$this->middlewareLocator->has($compilerClass)) {
            return null;
        }

        return $this->middlewareLocator->get($compilerClass);
    }
}
