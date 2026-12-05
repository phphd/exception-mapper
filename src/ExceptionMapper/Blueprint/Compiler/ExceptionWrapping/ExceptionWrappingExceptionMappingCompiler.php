<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerWalker;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use ReflectionClass;
use Reflector;
use Throwable;

/**
 * @internal
 *
 * @template TReflector of Reflector
 * @template TPrint of ExceptionMatcherBlueprint
 * @template-covariant TCompiler of ExceptionMappingCompiler<TReflector,TPrint>
 *
 * @implements ExceptionMappingCompilerDecorator<TReflector,TPrint>
 */
final class ExceptionWrappingExceptionMappingCompiler implements ExceptionMappingCompilerDecorator
{
    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>> */
        private readonly ExceptionMappingCompiler $compiler,
    ) {
    }

    public function withTransformation(ExceptionMappingCompilerWalker $walker): ExceptionMappingCompilerDecorator
    {
        return new self($walker->transform($this->compiler));
    }

    public function compile(Reflector $reflector, mixed ...$context): ?ExceptionMatcherBlueprint
    {
        try {
            return $this->compiler->compile($reflector, ...$context);
        } catch (Throwable $compilerFailure) {
            throw $this->compiler->wrapException($compilerFailure, $reflector, ...$context);
        }
    }

    public function __call(string $name, array $arguments): mixed
    {
        return $this->compiler->$name(...$arguments);
    }
}
