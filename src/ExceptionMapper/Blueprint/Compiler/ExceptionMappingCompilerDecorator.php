<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;
use Throwable;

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
abstract class ExceptionMappingCompilerDecorator implements ExceptionMappingCompiler
{
    /** @var TCompiler */
    public readonly ExceptionMappingCompiler $compiler;

    final public function withTransformation(ExceptionMappingCompilerWalker $walker): self
    {
        return new static(...[ // clone with
            ...$this->objectProperties(),
            'compiler' => $walker->transform($this->compiler),
        ]);
    }

    /**
     * @param TReflector $reflector
     *
     * @return null|TPrint
     */
    abstract public function compile(Reflector $reflector, mixed ...$context): ?ExceptionMatcherBlueprint;

    final public function __call(string $name, array $arguments): mixed
    {
        return $this->compiler->$name(...$arguments);
    }

    /** @return array<string,mixed> */
    private function objectProperties(): array
    {
        /** @var array<string,mixed> */
        return (fn (): array => get_object_vars($this))->bindTo($this, static::class)->call($this);
    }
}
