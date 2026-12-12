<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;

/**
 * @internal
 *
 * @template TReflector of Reflector
 * @template TPrint of ExceptionMatcherBlueprint
 *
 * @extends ExceptionMappingCompilerDecorator<TReflector,TPrint,ExceptionMappingCompiler<TReflector,TPrint>>
 */
final class EagerExceptionMappingCompiler extends ExceptionMappingCompilerDecorator
{
    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<TReflector,TPrint> */
        public readonly ExceptionMappingCompiler $compiler,
    ) {
    }

    public function compile(Reflector $reflector, mixed ...$context): ?ExceptionMatcherBlueprint
    {
        if (null === $print = $this->compiler->compile($reflector, ...$context)) {
            return null;
        }

        return $this->compiler->materialize($print);
    }
}
