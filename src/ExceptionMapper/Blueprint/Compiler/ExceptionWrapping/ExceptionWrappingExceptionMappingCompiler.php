<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;
use Throwable;

/**
 * @internal
 *
 * @template TReflector of Reflector
 * @template TPrint of ExceptionMatcherBlueprint
 * @template-covariant TCompiler of ExceptionMappingCompiler<TReflector,TPrint>
 *
 * @extends ExceptionMappingCompilerDecorator<TReflector,TPrint,TCompiler>
 */
final class ExceptionWrappingExceptionMappingCompiler extends ExceptionMappingCompilerDecorator
{
    /** @api */
    public function __construct(
        /** @var TCompiler */
        public readonly ExceptionMappingCompiler $compiler,
    ) {
    }

    public function compile(Reflector $reflector, mixed ...$context): ?ExceptionMatcherBlueprint
    {
        try {
            return $this->compiler->compile($reflector, ...$context);
        } catch (Throwable $compilerFailure) {
            throw $this->compiler->wrapException($compilerFailure, $reflector, ...$context);
        }
    }
}
