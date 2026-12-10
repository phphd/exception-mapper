<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use ReflectionAttribute;
use Reflector;
use Throwable;

/**
 * @internal
 *
 * @extends ExceptionMappingCompilerDecorator<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>,ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>>
 * @implements EagerExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>
 */
final class EagerCatchExceptionMappingCompiler extends ExceptionMappingCompilerDecorator implements EagerExceptionMappingCompiler
{
    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>> */
        public readonly ExceptionMappingCompiler $compiler,
    ) {
    }

    /** @param ReflectionAttribute<Catch_<Throwable,Throwable>> $reflector */
    public function compile(Reflector $reflector, mixed ...$context): ?CatchExceptionMatcherBlueprint
    {
        if (null === $catchPrint = $this->compiler->compile($reflector, ...$context)) {
            return null;
        }

        return $this->compiler->materialize($catchPrint);
    }
}
