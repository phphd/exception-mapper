<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;
use Throwable;

use function get_object_vars;

/**
 * @internal
 *
 * @template TReflector of Reflector
 * @template TPrint of ExceptionMatcherBlueprint
 *
 * @template-covariant TCompiler of ExceptionMappingCompiler<TReflector,TPrint>
 *
 * @implements ExceptionMappingCompiler<TReflector,TPrint>
 */
abstract class ExceptionMappingCompilerDecorator implements ExceptionMappingCompiler, ExceptionMappingCompilerDecoratorPrototype
{
    /** @var TCompiler */
    public readonly ExceptionMappingCompiler $compiler; // @phpstan-ignore property.uninitializedReadonly

    final public function deriveWith(ExceptionMappingCompilerDeriver $deriver): ExceptionMappingCompiler
    {
        $decoratorStackDeriver = DecoratorStackExceptionMappingCompilerDeriver::of($deriver);

        $decoratorStackDeriver->addToStack($this);

        return $this->compiler->deriveWith($decoratorStackDeriver);
    }

    /** @param TReflector $reflector */
    final public function wrapException(Throwable $exception, Reflector $reflector, mixed ...$context): ExceptionMappingPrintCompilationFailedException
    {
        return $this->compiler->wrapException($exception, $reflector, ...$context);
    }

    /**
     * @param TReflector $reflector
     *
     * @return null|TPrint
     */
    abstract public function compile(Reflector $reflector, mixed ...$context): ?ExceptionMatcherBlueprint;

    /**
     * @param TPrint $print
     *
     * @return TPrint
     */
    final public function materialize(ExceptionMatcherBlueprint $print): ExceptionMatcherBlueprint
    {
        return $this->compiler->materialize($print);
    }

    /**
     * @api
     *
     * @param list<mixed> $arguments
     */
    final public function __call(string $name, array $arguments): mixed
    {
        return $this->compiler->{$name}(...$arguments); // @phpstan-ignore method.dynamicName
    }

    /** @psalm-suppress InvalidReturnType, InvalidReturnStatement */
    final public function decorate(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        return $this->cloneWith(['compiler' => $compiler]); // @phpstan-ignore return.type (decorator stands in for the compiler type it wraps)
    }

    /**
     * @param array<string,mixed> $properties
     *
     * @codeCoverageIgnore - A pre-PHP8.5 path is covered by other CI runs
     */
    private function cloneWith(array $properties): static
    {
        if (\PHP_VERSION_ID < 80500) {
            /** @psalm-suppress UnsafeInstantiation, TooManyArguments */
            return new static(...$properties + $this->getObjectProperties()); // @phpstan-ignore new.static, return.type
        }

        /** @var static */ // Quoted 'clone' preserves 8.1-8.4 parsers compatibility
        return 'clone'($this, $properties); // @phpstan-ignore callable.nonCallable
    }

    /** @return array<string,mixed> */
    private function getObjectProperties(): array
    {
        /** @var array<string,mixed> */
        return (fn(): array => get_object_vars($this))->call($this);
    }
}
