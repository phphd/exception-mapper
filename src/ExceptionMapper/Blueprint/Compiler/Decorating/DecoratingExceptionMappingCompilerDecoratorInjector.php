<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Decorating;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecoratorInjector;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;
use Reflector;

/** @internal */
final class DecoratingExceptionMappingCompilerDecoratorInjector implements ExceptionMappingCompilerDecoratorInjector
{
    /** @api */
    public function __construct(
        /** @var class-string<ExceptionMappingCompilerDecorator<Reflector,ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcher>>> */
        private readonly string $decoratorClass,
    ) {
    }

    /**
     * @template TReflector of Reflector
     * @template TPrint of ExceptionMatcherBlueprint
     *
     * @param ExceptionMappingCompiler<TReflector,TPrint> $compiler
     *
     * @return ExceptionMappingCompilerDecorator<TReflector,TPrint>
     */
    public function injectTo(ExceptionMappingCompiler $compiler): ExceptionMappingCompilerDecorator
    {
        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->injecting($this);
        }

        /** @var ExceptionMappingCompilerDecorator<TReflector,TPrint> $decoratedCompiler */
        $decoratedCompiler = new ($this->decoratorClass)($compiler->injecting($this));

        return $decoratedCompiler;
    }
}
