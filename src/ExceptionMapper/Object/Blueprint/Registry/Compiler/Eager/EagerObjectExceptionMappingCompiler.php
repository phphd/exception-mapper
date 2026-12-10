<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use ReflectionClass;
use Reflector;

/**
 * @internal
 *
 * @extends ExceptionMappingCompilerDecorator<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>,ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>>
 * @implements EagerExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>
 */
final class EagerObjectExceptionMappingCompiler extends ExceptionMappingCompilerDecorator implements EagerExceptionMappingCompiler
{
    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>> */
        public readonly ExceptionMappingCompiler $compiler,
    ) {
    }

    /** @param ReflectionClass<object> $reflector */
    public function compile(Reflector $reflector, mixed ...$context): ?ObjectExceptionMatcherBlueprint
    {
        if (null === $objectPrint = $this->compiler->compile($reflector, ...$context)) {
            return null;
        }

        return $this->compiler->materialize($objectPrint);
    }
}
